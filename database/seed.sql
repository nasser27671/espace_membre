USE espace_membre;

INSERT INTO formations (name)
VALUES
('Développement Web'),
('Design Graphique'),
('Data'),
('Cybersécurité');

INSERT INTO users (name, last_name, email, password, formation_id)
VALUES
    ('Léa', 'Martin', 'lea.martin@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 1),
    ('Hugo', 'Bernard', 'hugo.bernard@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 1),
    ('Emma', 'Laurent', 'emma.laurent@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 2),
    ('Lucas', 'Moreau', 'lucas.moreau@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 1),
    ('Chloé', 'Petit', 'chloe.petit@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 3),
    ('Nathan', 'Roux', 'nathan.roux@example.com', '$2y$12$t5SYgg5fX0QToKoacsPe3.jU65n4JTVwvAwRgo.MwwcVm.cwaLlKG%', 2);

    INSERT INTO connexion (user_id, connected_at)
VALUES
    (1, '2026-12-21 09:05:00'),
    (1, '2026-12-22 09:10:00'),
    (1, '2026-12-24 14:30:00'),
    (2, '2026-12-21 09:12:00'),
    (2, '2026-12-23 10:00:00'),
    (3, '2026-12-22 08:55:00'),
    (5, '2026-12-23 16:20:00'),
    (5, '2026-12-24 09:00:00');

    SELECT * FROM users;