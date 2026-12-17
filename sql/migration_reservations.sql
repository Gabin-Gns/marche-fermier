-- À exécuter UNE SEULE FOIS sur une base existante, après sauvegarde.
ALTER TABLE reservation
  ADD COLUMN active_marker TINYINT GENERATED ALWAYS AS (CASE WHEN statut = 'confirmee' THEN 1 ELSE NULL END) STORED,
  ADD INDEX idx_reservation_commercant (id_commercant),
  ADD INDEX idx_reservation_stand (id_stand),
  DROP INDEX reservation_unique,
  DROP INDEX stand_unique,
  ADD UNIQUE KEY reservation_unique (id_commercant, id_jour, active_marker),
  ADD UNIQUE KEY stand_unique (id_stand, id_jour, active_marker);
