CREATE DATABASE auth_boilerplate;

CREATE USER auth_boilerplate_user WITH ENCRYPTED PASSWORD '1231230';

GRANT ALL PRIVILEGES ON DATABASE auth_boilerplate TO auth_boilerplate_user;

\c auth_boilerplate
GRANT ALL ON SCHEMA public TO auth_boilerplate_user;