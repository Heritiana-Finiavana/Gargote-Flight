PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO roles (code, label) VALUES
    ('USER', 'Utilisateur'),
    ('MANAGER', 'Gestionnaire'),
    ('ADMIN', 'Administrateur');

-- ============================================================================
-- 1. CATÉGORIES (Contexte Gargote / Restaurant)
-- ============================================================================
INSERT INTO categories (id, name) VALUES
    (1, 'Plats Traditionnels'),
    (2, 'Grillades & Rôtisseries'),
    (3, 'Accompagnements'),
    (4, 'Boissons & Jus Naturels'),
    (5, 'Desserts');

-- ============================================================================
-- 2. UTILISATEURS (Mot de passe en clair pour test / à adapter selon hash)
--    Note : Les rôles sont : 1=USER, 2=MANAGER, 3=ADMIN
-- ============================================================================
INSERT INTO users (id, role_id, name, email, password, email_verified_at, created_at, updated_at) VALUES
    (1, 3, 'Administrateur', 'admin@gargote.local', '$2y$12$F7WHCKYgCV3Z5pNkQ1O8Le29B0fxFQX93hu7WO/jO15sIEWNGHc2C', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (2, 2, 'Rivo Gestionnaire', 'manager@gargote.local', '$2y$12$bXSzV2ECau.iYZXzeF7cS.JgaaFO5/tcMVXQKFNt2ZQqpfPoyMd92', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (3, 1, 'Soa Serveuse', 'soa.serveur@gargote.local', '$2y$12$.kRkP6HTwWKqZm9ztRbx9uZRdeotUwmH.0O6Re/tSOt8yWHeu7ah.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (4, 1, 'Faly Serveur', 'faly.serveur@gargote.local', '$2y$12$.kRkP6HTwWKqZm9ztRbx9uZRdeotUwmH.0O6Re/tSOt8yWHeu7ah.', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- ============================================================================
-- 3. CLIENTS
-- ============================================================================
INSERT INTO customers (id, name, phone, email, address, created_at, updated_at) VALUES
    (1, 'Rakoto Jean', '034 11 222 33', 'rakoto.jean@gmail.com', 'Lot II B 12 Ankatso', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (2, 'Rasoa Marie', '032 44 555 66', 'rasoa.marie@moov.mg', 'Lot IV G 45 Mahamasina', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (3, 'Andry Nirina', '033 77 888 99', 'andry.nirina@yahoo.fr', 'Lot A 102 Andoharanofotsy', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (4, 'Société STAR Dépôt', '020 22 123 45', 'contact@stardepot.mg', 'Zone Industrielle Tanjombato', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
    (5, 'Client de Passage', NULL, NULL, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- ============================================================================
-- 4. PLATS & PRODUITS
-- ============================================================================
INSERT INTO plats (id, name, price, category_id, is_available, deleted_at) VALUES
    -- Plats Traditionnels
    (1, 'Ravitoto sy Henakisoa', 12000.00, 1, 1, NULL),
    (2, 'Henan-kisoa sy Voanjobory', 13000.00, 1, 1, NULL),
    (3, 'Romazava Vienty', 11000.00, 1, 1, NULL),
    
    -- Grillades
    (4, 'Brochettes de Zébu (x3)', 9000.00, 2, 1, NULL),
    (5, 'Poulet Grillé Entier', 28000.00, 2, 1, NULL),
    (6, 'Demi-Poulet Frites', 15000.00, 2, 0, NULL),

    -- Accompagnements
    (7, 'Plat de Vary Gasy (Riz rouge)', 2000.00, 3, 1, NULL),
    (8, 'Portion de Frites Maison', 4000.00, 3, 1, NULL),
    (9, 'Achards de Légumes', 2500.00, 3, 1, NULL),

    -- Boissons
    (10, 'Jus de Corossol Frais (50cl)', 5000.00, 4, 1, NULL),
    (11, 'Eau Vive 1.5L', 3500.00, 4, 1, NULL),
    (12, 'THB Pilsener 65cl', 6000.00, 4, 1, NULL),

    -- Desserts
    (13, 'Mofo Gasy au Miel (x4)', 3000.00, 5, 1, NULL),
    (14, 'Salade de Fruits de Saison', 4500.00, 5, 1, NULL);

-- ============================================================================
-- 5. COMMANDES
-- ============================================================================
INSERT INTO orders (id, customer_id, user_id, table_number, status, date_order, deleted_at) VALUES
    (1, 1, 3, 'Table 01', 'PAYEE', '2026-12-05', NULL),
    (2, 2, 4, 'Table 04', 'SERVIE', '2026-12-06', NULL),
    (3, 3, 3, 'Table 02', 'EN_PREPARATION', '2026-12-07', NULL),
    (4, 5, 4, 'Comptoir A', 'EN_ATTENTE', '2026-12-07', NULL),
    (5, 4, 3, 'Terrasse 03', 'ANNULEE', '2026-12-07', NULL);

-- ============================================================================
-- 6. LIGNES DE COMMANDES (Détails)
-- ============================================================================
INSERT INTO orders_lines (order_id, plat_id, quantity, unit_price) VALUES
    -- Commande 1 (Table 01 - Rakoto Jean)
    (1, 1, 1, 12000.00), -- 1x Ravitoto sy Henakisoa
    (1, 7, 1, 2000.00),  -- 1x Vary Gasy
    (1, 12, 1, 6000.00), -- 1x THB 65cl

    -- Commande 2 (Table 04 - Rasoa Marie)
    (2, 6, 1, 15000.00), -- 1x Demi-Poulet Frites
    (2, 10, 1, 5000.00), -- 1x Jus de Corossol
    (2, 14, 1, 4500.00), -- 1x Salade de fruits

    -- Commande 3 (Table 02 - Andry Nirina)
    (3, 4, 2, 9000.00),  -- 2x Brochettes (18 000)
    (3, 8, 1, 4000.00),  -- 1x Portion frites
    (3, 11, 1, 3500.00), -- 1x Eau Vive

    -- Commande 4 (Comptoir A - Passage)
    (4, 2, 1, 13000.00), -- 1x Voanjobory
    (4, 7, 1, 2000.00),  -- 1x Vary Gasy

    -- Commande 5 (Terrasse 03 - Société STAR)
    (5, 5, 1, 28000.00), -- 1x Poulet Grillé Entier
    (5, 8, 2, 4000.00),  -- 2x Frites
    (5, 12, 3, 6000.00); -- 3x THB 65cl

-- ============================================================================
-- 7. JOURNAL D'AUDIT (Exemples initiaux)
-- ============================================================================
INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address) VALUES
    (1, 'CREATE', 'plat', 1, 'Ajout du plat Ravitoto sy Henakisoa', '127.0.0.1'),
    (2, 'UPDATE_STATUS', 'order', 1, 'Passage au statut PAYEE', '127.0.0.1'),
    (2, 'TOGGLE_AVAILABILITY', 'plat', 6, 'Demi-Poulet Frites marqué en rupture', '127.0.0.1');

-- ============================================================================
-- 8. STOCKS INITIAUX & MOUVEMENTS
-- ============================================================================
INSERT INTO stocks (plat_id, quantity, min_threshold) VALUES
    (1, 20, 5),
    (2, 15, 5),
    (3, 18, 5),
    (4, 25, 5),
    (5, 8, 3),
    (6, 0, 5), -- En rupture (is_available = 0)
    (7, 40, 10),
    (8, 30, 8),
    (9, 25, 5),
    (10, 12, 4),
    (11, 24, 6),
    (12, 36, 10),
    (13, 20, 5),
    (14, 10, 4);

INSERT INTO stock_movements (plat_id, type, quantity, reason, user_id) VALUES
    (1, 'ENTREE', 20, 'Stock initial du jour', 1),
    (2, 'ENTREE', 15, 'Stock initial du jour', 1),
    (3, 'ENTREE', 18, 'Stock initial du jour', 1),
    (4, 'ENTREE', 25, 'Stock initial du jour', 1),
    (5, 'ENTREE', 8, 'Stock initial du jour', 1),
    (7, 'ENTREE', 40, 'Stock initial du jour', 1),
    (8, 'ENTREE', 30, 'Stock initial du jour', 1),
    (9, 'ENTREE', 25, 'Stock initial du jour', 1),
    (10, 'ENTREE', 12, 'Stock initial du jour', 1),
    (11, 'ENTREE', 24, 'Stock initial du jour', 1),
    (12, 'ENTREE', 36, 'Stock initial du jour', 1),
    (13, 'ENTREE', 20, 'Stock initial du jour', 1),
    (14, 'ENTREE', 10, 'Stock initial du jour', 1);

-- ============================================================================
-- 9. HISTORIQUE DES STATUTS DE COMMANDES
-- ============================================================================
INSERT INTO order_status_history (order_id, old_status, new_status, user_id, created_at) VALUES
    (1, NULL, 'EN_ATTENTE', 3, '2026-12-05 11:30:00'),
    (1, 'EN_ATTENTE', 'EN_PREPARATION', 2, '2026-12-05 11:35:00'),
    (1, 'EN_PREPARATION', 'SERVIE', 3, '2026-12-05 11:50:00'),
    (1, 'SERVIE', 'PAYEE', 2, '2026-12-05 12:20:00'),
    (2, NULL, 'EN_ATTENTE', 4, '2026-12-06 12:00:00'),
    (2, 'EN_ATTENTE', 'EN_PREPARATION', 2, '2026-12-06 12:05:00'),
    (2, 'EN_PREPARATION', 'SERVIE', 4, '2026-12-06 12:20:00'),
    (3, NULL, 'EN_ATTENTE', 3, '2026-12-07 12:15:00'),
    (3, 'EN_ATTENTE', 'EN_PREPARATION', 2, '2026-12-07 12:18:00'),
    (4, NULL, 'EN_ATTENTE', 4, '2026-12-07 13:00:00'),
    (5, NULL, 'EN_ATTENTE', 3, '2026-12-07 13:10:00'),
    (5, 'EN_ATTENTE', 'ANNULEE', 2, '2026-12-07 13:15:00');