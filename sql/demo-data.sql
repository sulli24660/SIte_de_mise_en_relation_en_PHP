-- Données de démonstration TomTroc
-- À importer APRÈS tomtroc.sql, dans une base vide.
-- Copier aussi les images de sql/demo-covers/ dans public/uploads/books/.
-- Tous les comptes ont le même mot de passe de test : TomTroc2026!

SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `users` (`id`, `pseudo`, `email`, `password`, `created_at`) VALUES
(1, 'CamilleClubLit', 'camille@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2025-03-12 10:00:00'),
(2, 'Alexlecture', 'alex@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2025-06-02 18:30:00'),
(3, 'Nathalire', 'nathalie@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2025-09-21 09:15:00'),
(4, 'Hugo1990_12', 'hugo@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2026-01-08 14:45:00'),
(5, 'Sas634', 'sas@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2026-04-17 20:10:00'),
(6, 'Lotrfanclub67', 'lotr@tomtroc.test', '$2y$10$QGMb1r5o9FlxkDdy6OGZ.ODbJbISbMgjGAMeNVO8pawgRId3KEP6m', '2026-07-30 11:00:00');

INSERT INTO `books` (`id`, `user_id`, `title`, `author`, `image`, `description`, `is_available`, `created_at`) VALUES
(1, 1, 'Esther', 'Alabaster', 'cover-esther.jpg', 'Une édition magnifique, illustrée de photographies. Parfait pour une lecture lente et contemplative.', 1, '2026-10-01 10:00:00'),
(2, 3, 'The Kinfolk Table', 'Nathan Williams', 'cover-kinfolk-table.jpg', 'Un recueil de recettes simples et d''histoires autour de la table. Les photos donnent envie de recevoir ses amis.', 1, '2026-10-03 10:00:00'),
(3, 2, 'Wabi Sabi', 'Beth Kempton', 'cover-wabi-sabi.jpg', 'Une introduction douce à la philosophie japonaise de l''imperfection. Livre en très bon état.', 1, '2026-10-05 10:00:00'),
(4, 4, 'Milk & honey', 'Rupi Kaur', 'cover-milk-and-honey.jpg', 'Un recueil de poèmes courts et touchants. Quelques pages cornées, sinon comme neuf.', 1, '2026-10-07 10:00:00'),
(5, 4, 'Hygge', 'Meik Wiking', 'cover-hygge.jpg', 'Le guide du bonheur à la danoise : bougies, plaids et bons moments. Idéal pour l''hiver.', 1, '2026-10-09 10:00:00'),
(6, 5, 'Thinking, Fast & Slow', 'Daniel Kahneman', 'cover-thinking-fast-slow.jpg', 'Un classique sur la façon dont nous prenons nos décisions. Dense mais passionnant.', 0, '2026-10-11 10:00:00'),
(7, 1, 'Psalms', 'Alabaster', 'cover-psalms.jpg', 'Même collection qu''Esther, aussi belle. Je l''échange contre un roman.', 1, '2026-10-13 10:00:00'),
(8, 2, 'Minimalist Graphics', 'Julia Schonlau', 'cover-minimalist-graphics.jpg', 'Plein d''exemples de graphisme épuré. Utile pour qui aime le design.', 1, '2026-10-15 10:00:00'),
(9, 3, 'Company Of One', 'Paul Jarvis', 'cover-company-of-one.jpg', 'Un livre qui invite à rester petit et indépendant plutôt que de grandir à tout prix.', 1, '2026-10-17 10:00:00'),
(10, 6, 'The Two Towers', 'J.R.R Tolkien', 'cover-two-towers.jpg', 'Deuxième tome du Seigneur des anneaux, édition anglaise. Couverture légèrement abîmée.', 1, '2026-10-19 10:00:00'),
(11, 6, 'Narnia', 'C.S Lewis', 'cover-narnia.jpg', 'L''intégrale des Chroniques de Narnia. Actuellement prêtée à une amie.', 0, '2026-10-21 10:00:00'),
(12, 5, 'Innovation', 'Matt Ridley', 'cover-innovation.jpg', 'Comment naissent les idées nouvelles, avec beaucoup d''exemples historiques.', 1, '2026-10-23 10:00:00'),
(13, 1, 'Delight!', 'Justin Rossow', 'cover-delight.jpg', 'Un petit livre plein d''énergie sur la joie au quotidien. Actuellement réservé.', 0, '2026-10-25 10:00:00'),
(14, 3, 'Milwaukee Mission', 'Elder Cooper Low', 'cover-milwaukee-mission.jpg', 'Une couverture sobre et élégante. Lu une fois, comme neuf.', 1, '2026-10-27 10:00:00'),
(15, 4, 'A Book Full Of Hope', 'Rupi Kaur', 'cover-book-full-of-hope.jpg', 'Des textes courts et lumineux, parfaits à lire par petites touches.', 1, '2026-10-29 10:00:00'),
(16, 6, 'The Subtle Art Of Not Giving A F*ck', 'Mark Manson', 'cover-subtle-art.jpg', 'Un livre de développement personnel au ton direct et plein d''humour.', 1, '2026-10-31 10:00:00');

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `content`, `is_read`, `created_at`) VALUES
(1, 2, 3, 'Bonjour ! The Kinfolk Table est-il toujours disponible ?', 1, '2026-11-20 15:44:00'),
(2, 3, 2, 'Oui, il l''est. Tu aurais Wabi Sabi à échanger ?', 1, '2026-11-20 15:48:00'),
(3, 2, 3, 'Avec plaisir, on se retrouve samedi ?', 0, '2026-11-21 09:12:00'),
(4, 4, 1, 'Salut Camille, Psalms m''intéresse beaucoup !', 0, '2026-11-22 18:05:00'),
(5, 5, 6, 'Je suis fan de Tolkien, on peut échanger The Two Towers ?', 1, '2026-11-23 20:30:00');

COMMIT;
