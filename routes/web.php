<?php

use App\Http\Controllers\Tournament\AdminController;
use App\Http\Controllers\Tournament\GroupController;
use App\Http\Controllers\Tournament\MatchController;
use App\Http\Controllers\Tournament\PlayerController;
use App\Http\Controllers\Tournament\PlayoffController;
use App\Http\Controllers\Tournament\PortalController;
use App\Http\Controllers\Tournament\ResultController;
use App\Http\Controllers\Tournament\StandingController;
use App\Http\Controllers\Tournament\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'landing'])->name('landing');
Route::get('/main.php', [PortalController::class, 'landing'])->name('legacy.main');

Route::get('/team_login.php', [PortalController::class, 'portal'])->name('portal');
Route::get('/login', [PortalController::class, 'portal'])->name('login');
Route::get('/admin_login.php', [PortalController::class, 'portal'])->name('legacy.admin.login');
Route::get('/team_SignUp.php', [PortalController::class, 'portal'])->name('legacy.team.signup');
Route::post('/team/login', [PortalController::class, 'teamLogin'])->name('team.login');
Route::post('/team_Logincheck.php', [PortalController::class, 'teamLogin'])->name('legacy.team.logincheck');
Route::post('/team/register', [PortalController::class, 'teamRegister'])->name('team.register');
Route::post('/admin/login', [PortalController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin_Logincheck.php', [PortalController::class, 'adminLogin'])->name('legacy.admin.logincheck');
Route::get('/admin_signup.php', [PortalController::class, 'adminSignupForm'])->name('admin.signup');
Route::post('/admin_signup.php', [PortalController::class, 'adminSignup'])->name('admin.signup.store');
Route::get('/logout.php', [PortalController::class, 'logout'])->name('legacy.logout');
Route::post('/logout', [PortalController::class, 'logout'])->name('logout');

Route::get('/admin_dashboard.php', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/list_teams.php', [AdminController::class, 'teams'])->name('admin.teams');
Route::get('/delete_team.php', [AdminController::class, 'deleteTeams'])->name('admin.teams.delete');
Route::post('/delete_team.php', [AdminController::class, 'destroyTeam'])->name('legacy.admin.teams.destroy');
Route::delete('/delete_team.php', [AdminController::class, 'destroyTeam'])->name('admin.teams.destroy');
Route::get('/player_list.php', [PlayerController::class, 'adminList'])->name('admin.players.list');

Route::get('/group_page.php', [GroupController::class, 'index'])->name('admin.groups');
Route::post('/shuffle_groups.php', [GroupController::class, 'generate'])->name('admin.groups.generate');
Route::post('/seeded_process.php', [GroupController::class, 'seeded'])->name('admin.groups.seeded');
Route::post('/clear_groups.php', [GroupController::class, 'clear'])->name('legacy.admin.groups.clear');
Route::delete('/clear_groups.php', [GroupController::class, 'clear'])->name('admin.groups.clear');
Route::post('/process_seeded_team.php', [GroupController::class, 'processSeededTeam'])->name('legacy.admin.groups.process-seeded');

Route::get('/matches.php', [MatchController::class, 'index'])->name('admin.matches');
Route::post('/matches.php', [MatchController::class, 'update'])->name('admin.matches.update');
Route::get('/group_standing.php', [StandingController::class, 'index'])->name('admin.standings');
Route::get('/playoff_bracket.php', [PlayoffController::class, 'index'])->name('admin.playoffs');
Route::post('/playoff_match_result.php', [PlayoffController::class, 'save'])->name('admin.playoffs.save');
Route::get('/result.php', [ResultController::class, 'index'])->name('admin.results');
Route::post('/result.php', [ResultController::class, 'index'])->name('legacy.admin.results.post');
Route::get('/save_results.php', [ResultController::class, 'saveForm'])->name('admin.results.save');
Route::post('/save_results.php', [ResultController::class, 'save'])->name('admin.results.store');
Route::post('/add_tournament_date.php', [ResultController::class, 'addDate'])->name('admin.results.date');
Route::get('/run.php', [ResultController::class, 'saveForm'])->name('legacy.run');

Route::get('/team_page.php', [TeamController::class, 'dashboard'])->name('team.dashboard');
Route::get('/update_team.php', [TeamController::class, 'edit'])->name('team.profile.edit');
Route::post('/update_team.php', [TeamController::class, 'update'])->name('legacy.team.profile.update');
Route::put('/update_team.php', [TeamController::class, 'update'])->name('team.profile.update');
Route::get('/team_registeredTeam.php', [TeamController::class, 'registeredTeams'])->name('team.registered-teams');
Route::get('/team_group.php', [TeamController::class, 'groups'])->name('team.groups');
Route::get('/team_matches.php', [TeamController::class, 'matches'])->name('team.matches');
Route::get('/team_groupStandings.php', [TeamController::class, 'standings'])->name('team.standings');
Route::get('/team_playoff.php', [TeamController::class, 'playoff'])->name('team.playoffs');

Route::get('/player_page.php', [PlayerController::class, 'index'])->name('team.players.index');
Route::get('/add_player.php', [PlayerController::class, 'create'])->name('team.players.create');
Route::post('/add_player_process.php', [PlayerController::class, 'store'])->name('team.players.store');
Route::get('/edit_player.php', [PlayerController::class, 'edit'])->name('team.players.edit');
Route::post('/edit_player.php', [PlayerController::class, 'update'])->name('legacy.team.players.update');
Route::put('/edit_player.php', [PlayerController::class, 'update'])->name('team.players.update');
Route::get('/delete_player.php', [PlayerController::class, 'destroy'])->name('legacy.team.players.destroy');
Route::delete('/delete_player.php', [PlayerController::class, 'destroy'])->name('team.players.destroy');
