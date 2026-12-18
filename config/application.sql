PRAGMA foreign_keys = ON;

-- --------------------
-- Registered databases
-- --------------------

CREATE TABLE IF NOT EXISTS databases (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- --------------------
-- Inserting default databases
-- --------------------

INSERT INTO databases (name)
VALUES ('gestionnaire_bdd'), ('brave_and_supply'), ('amiral_des_mers'),('ctf_brave_and_supply_V1'),('ctf_brave_and_supply_V2');