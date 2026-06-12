-- init.sql

-- Tabla de Clientes B2B
CREATE TABLE IF NOT EXISTS clientes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre_comercial TEXT NOT NULL,
    rut TEXT NOT NULL UNIQUE,
    direccion TEXT,
    categoria TEXT CHECK(categoria IN ('Regular', 'Preferencial')) NOT NULL,
    contacto_nombre TEXT,
    contacto_correo TEXT,
    porcentaje_oferta REAL DEFAULT 0
);

-- Tabla de Camisetas
CREATE TABLE IF NOT EXISTS camisetas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL,
    club TEXT NOT NULL,
    pais TEXT,
    tipo TEXT,
    color TEXT,
    precio INTEGER NOT NULL,
    detalles TEXT,
    codigo_producto TEXT UNIQUE NOT NULL
);

-- Tabla de Tallas
CREATE TABLE IF NOT EXISTS tallas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT UNIQUE NOT NULL
);

-- Tabla Pivot (Relación Muchos a Muchos: Camisetas <-> Tallas)
CREATE TABLE IF NOT EXISTS camiseta_talla (
    camiseta_id INTEGER,
    talla_id INTEGER,
    PRIMARY KEY (camiseta_id, talla_id),
    FOREIGN KEY (camiseta_id) REFERENCES camisetas(id) ON DELETE CASCADE,
    FOREIGN KEY (talla_id) REFERENCES tallas(id) ON DELETE CASCADE
);

-- Insertar algunas tallas por defecto
INSERT OR IGNORE INTO tallas (nombre) VALUES ('S'), ('M'), ('L'), ('XL'), ('XXL');
