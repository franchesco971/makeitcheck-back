-- Optimisations de base de données pour la recherche
-- Ces index améliorent significativement les performances des requêtes de recherche

-- Index pour la table Project
CREATE INDEX idx_project_title ON project(title);
CREATE INDEX idx_project_description ON project(description(100));
CREATE INDEX idx_project_start_date ON project(start_date);

-- Index pour la table User
CREATE INDEX idx_user_firstname ON user(first_name);
CREATE INDEX idx_user_lastname ON user(last_name);
CREATE INDEX idx_user_email ON user(email);
CREATE INDEX idx_user_username ON user(username);

-- Index composite pour les recherches fréquentes
CREATE INDEX idx_project_event ON project(event_id, start_date);

-- Index pour améliorer les jointures
CREATE INDEX idx_project_applicant ON project(applicant_id);

-- Vérifier les index créés
SHOW INDEX FROM project;
SHOW INDEX FROM user;
