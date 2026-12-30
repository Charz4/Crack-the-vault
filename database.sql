CREATE DATABASE ctv;



CREATE TABLE users
(
    id integer NOT NULL GENERATED ALWAYS AS IDENTITY ( INCREMENT 1 START 1 MINVALUE 1 MAXVALUE 2147483647 CACHE 1 ),
    username character varying(20) ,
    password_hash character varying(300),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_pkey PRIMARY KEY (id),
    CONSTRAINT users_username_check CHECK (length(username::text) >= 3)
);

CREATE TABLE game_progress
(
    user_id integer,
    level integer,
    score integer,
    vaults_opened integer DEFAULT 0,
    secret_number integer,
    attempts_used integer,
    guess_history json,
    status integer,
    last_played timestamp without time zone,
    CONSTRAINT fk_game_progress FOREIGN KEY (user_id)
        REFERENCES public.users (id) MATCH SIMPLE
        ON UPDATE NO ACTION
        ON DELETE NO ACTION,
    CONSTRAINT game_progress_level_check CHECK (level > 0),
    CONSTRAINT game_progress_score_check CHECK (score >= 0)
)
