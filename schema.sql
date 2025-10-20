
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(64) NOT NULL UNIQUE,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  password_hash VARCHAR(255) NOT NULL,
  date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_username (username)
);

INSERT INTO users (username, firstname, lastname, is_admin, password_hash) VALUES
  ('admin', 'Alice', 'Admin', 1, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('jdoe', 'John', 'Doe', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('msmith', 'Mary', 'Smith', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('bjohnson', 'Bob', 'Johnson', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('lwilson', 'Liam', 'Wilson', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('eclark', 'Emma', 'Clark', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('nmartin', 'Noah', 'Martin', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('oanderson', 'Olivia', 'Anderson', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('wthomas', 'William', 'Thomas', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.'),
  ('avaldez', 'Ava', 'Valdez', 0, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.');
