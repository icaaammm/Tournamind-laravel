<?php

namespace App\Http\Controllers\Tournament;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Team;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function landing()
    {
        return view('tournament.main');
    }

    public function portal(Request $request)
    {
        return view('tournament.auth.portal', [
            'mode' => $request->query('mode', 'login'),
        ]);
    }

    public function adminSignupForm()
    {
        return view('tournament.auth.admin-signup');
    }

    public function teamLogin(Request $request)
    {
        $data = $request->validate([
            'teamname' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $team = Team::query()
            ->where('team_name', $data['teamname'])
            ->where('password', $data['password'])
            ->first();

        if (! $team) {
            return back()->withInput()->with('error', 'Team Name or password is incorrect. Please try again.');
        }

        $request->session()->forget('admin_id');
        $request->session()->put('team_name', $team->team_name);

        return redirect()->route('team.dashboard')->with('success', 'Login Successful');
    }

    public function teamRegister(Request $request)
    {
        $data = $request->validate([
            'team_name' => ['required', 'string', 'max:100', 'unique:teams,team_name'],
            'manager_name' => ['required', 'string', 'max:100'],
            'manager_phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Team::query()->count() >= 16) {
            return back()->withInput()->with('error', 'Sorry, the maximum number of teams has already been registered. Please try again later.');
        }

        Team::query()->create($data);

        return redirect()->route('portal')->with('success', 'One Record has been added');
    }

    public function adminLogin(Request $request)
    {
        $data = $request->validate([
            'adminsid' => ['required', 'string'],
            'adminpass' => ['required', 'string'],
        ]);

        $admin = Admin::query()
            ->where('Admin_id', $data['adminsid'])
            ->where('password', $data['adminpass'])
            ->first();

        if (! $admin) {
            return redirect()->route('portal', ['mode' => 'admin'])->with('error', 'Login Unsuccessful');
        }

        $request->session()->forget('team_name');
        $request->session()->put('admin_id', $admin->Admin_id);

        return redirect()->route('admin.dashboard')->with('success', 'Login Successful');
    }

    public function adminSignup(Request $request)
    {
        $data = $request->validate([
            'AdminId' => ['required', 'string', 'max:50', 'unique:admins,Admin_id'],
            'password' => ['required', 'string'],
        ]);

        Admin::query()->create([
            'Admin_id' => $data['AdminId'],
            'password' => $data['password'],
        ]);

        return redirect()->route('portal', ['mode' => 'admin'])->with('success', 'One Record has been added');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['team_name', 'admin_id']);

        return redirect()->route('portal');
    }
}
