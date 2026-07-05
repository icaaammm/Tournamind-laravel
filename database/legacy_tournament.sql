CREATE DATABASE IF NOT EXISTS tournament;
USE tournament;

CREATE TABLE IF NOT EXISTS admins (
    Admin_id VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS teams (
    team_name VARCHAR(100) PRIMARY KEY,
    manager_name VARCHAR(100) NOT NULL,
    manager_phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    password VARCHAR(255) NOT NULL,
    positions VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(100) NOT NULL,
    player_age INT NOT NULL,
    player_ic VARCHAR(20) NOT NULL,
    player_phone VARCHAR(20) NOT NULL,
    player_team VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS teams_group (
    team_name VARCHAR(100) PRIMARY KEY,
    group_name VARCHAR(50) NOT NULL,
    position VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS matches (
    match_id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(50) NOT NULL,
    team1 VARCHAR(100) NOT NULL,
    team2 VARCHAR(100) NOT NULL,
    score_team1 INT DEFAULT 0,
    score_team2 INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS single_elimination_matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    round VARCHAR(50) NOT NULL,
    team1 VARCHAR(100) NOT NULL,
    team2 VARCHAR(100) NOT NULL,
    score_team1 INT DEFAULT 0,
    score_team2 INT DEFAULT 0,
    winner VARCHAR(100),
    losers VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS playoff_matchup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team1 VARCHAR(100) NOT NULL,
    team2 VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS group_standings (
    standing_id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(50) NOT NULL,
    team_name VARCHAR(100) NOT NULL,
    wins INT DEFAULT 0,
    draws INT DEFAULT 0,
    loses INT DEFAULT 0,
    points INT DEFAULT 0,
    goals_for INT DEFAULT 0,
    goals_against INT DEFAULT 0,
    goal_difference INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS tournament_results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    tournament_year VARCHAR(10),
    tournament_date DATE,
    winner VARCHAR(100),
    runner_up VARCHAR(100),
    third_place VARCHAR(100),
    fourth_place VARCHAR(100),
    remaining_teams TEXT
);
