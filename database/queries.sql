USE espace_membre;

SELECT users.last_name, users.name, formations.name AS formation
FROM users
    INNER JOIN formations ON users.formation_id = formations.id
ORDER BY users.last_name ASC;

SELECT formations.name AS formation, COUNT(users.id) AS nombre_membres
FROM formations
    LEFT JOIN users ON formations.id = users.formation_id
GROUP BY
    formations.id,
    formations.name;

SELECT users.name, users.last_name
FROM users
    LEFT JOIN connexion ON users.id = connexion.user_id
WHERE
    connexion.id IS NULL;

SELECT users.name, users.last_name, MAX(connexion.connected_at) AS derniere_connexion
FROM users
    LEFT JOIN connexion ON users.id = connexion.user_id
GROUP BY
    users.id,
    users.name,
    users.last_name
ORDER BY derniere_connexion DESC;

SELECT users.name, users.last_name, formations.name AS formation, connexion.connected_at
FROM
    connexion
    INNER JOIN users ON connexion.user_id = users.id
    INNER JOIN formations ON users.formation_id = formations.id
ORDER BY connexion.connected_at DESC;