<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->string('Admin_id', 50)->primary();
                $table->string('password');
            });
        }

        if (! Schema::hasTable('teams')) {
            Schema::create('teams', function (Blueprint $table) {
                $table->string('team_name', 100)->primary();
                $table->string('manager_name', 100);
                $table->string('manager_phone', 20);
                $table->text('address');
                $table->string('password');
                $table->string('positions', 50)->nullable();
            });
        }

        if (! Schema::hasTable('players')) {
            Schema::create('players', function (Blueprint $table) {
                $table->increments('player_id');
                $table->string('player_name', 100);
                $table->integer('player_age');
                $table->string('player_ic', 20);
                $table->string('player_phone', 20);
                $table->string('player_team', 100);
            });
        }

        if (! Schema::hasTable('teams_group')) {
            Schema::create('teams_group', function (Blueprint $table) {
                $table->string('team_name', 100)->primary();
                $table->string('group_name', 50);
                $table->string('position', 50)->nullable();
            });
        }

        if (! Schema::hasTable('matches')) {
            Schema::create('matches', function (Blueprint $table) {
                $table->increments('match_id');
                $table->string('group_name', 50);
                $table->string('team1', 100);
                $table->string('team2', 100);
                $table->integer('score_team1')->default(0);
                $table->integer('score_team2')->default(0);
            });
        }

        if (! Schema::hasTable('single_elimination_matches')) {
            Schema::create('single_elimination_matches', function (Blueprint $table) {
                $table->increments('id');
                $table->string('round', 50);
                $table->string('team1', 100);
                $table->string('team2', 100);
                $table->integer('score_team1')->default(0);
                $table->integer('score_team2')->default(0);
                $table->string('winner', 100)->nullable();
                $table->string('losers', 100)->nullable();
            });
        }

        if (! Schema::hasTable('playoff_matchup')) {
            Schema::create('playoff_matchup', function (Blueprint $table) {
                $table->increments('id');
                $table->string('team1', 100);
                $table->string('team2', 100);
            });
        }

        if (! Schema::hasTable('group_standings')) {
            Schema::create('group_standings', function (Blueprint $table) {
                $table->increments('standing_id');
                $table->string('group_name', 50);
                $table->string('team_name', 100);
                $table->integer('wins')->default(0);
                $table->integer('draws')->default(0);
                $table->integer('loses')->default(0);
                $table->integer('points')->default(0);
                $table->integer('goals_for')->default(0);
                $table->integer('goals_against')->default(0);
                $table->integer('goal_difference')->default(0);
            });
        }

        if (! Schema::hasTable('tournament_results')) {
            Schema::create('tournament_results', function (Blueprint $table) {
                $table->increments('result_id');
                $table->string('tournament_year', 10)->nullable();
                $table->date('tournament_date')->nullable();
                $table->string('winner', 100)->nullable();
                $table->string('runner_up', 100)->nullable();
                $table->string('third_place', 100)->nullable();
                $table->string('fourth_place', 100)->nullable();
                $table->text('remaining_teams')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_results');
        Schema::dropIfExists('group_standings');
        Schema::dropIfExists('playoff_matchup');
        Schema::dropIfExists('single_elimination_matches');
        Schema::dropIfExists('matches');
        Schema::dropIfExists('teams_group');
        Schema::dropIfExists('players');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('admins');
    }
};
