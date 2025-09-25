CREATE TABLE tbl_imagen (
    id_imagen INT PRIMARY KEY,
    url_imagen VARCHAR(300),
    descripcion TEXT
);

CREATE TABLE tbl_pagina (
    id_pagina INT PRIMARY KEY,
    titulo VARCHAR(300),
    contenido_texto TEXT,
    contenido_imagen TEXT
);

CREATE TABLE tbl_menu (
    id_menu INT PRIMARY KEY,
    nombre VARCHAR(300),
    url VARCHAR(300)
);

CREATE TABLE tbl_encabezado (
    id_encabezado INT PRIMARY KEY,
    logo_url VARCHAR(300),
    imagen_encabezado_url VARCHAR(300)
);

CREATE TABLE tbl_pagina_imagen (
    id_pagina INT,
    id_imagen INT,
    PRIMARY KEY (id_pagina, id_imagen),
    FOREIGN KEY (id_pagina) REFERENCES tbl_pagina(id_pagina),
    FOREIGN KEY (id_imagen) REFERENCES tbl_imagen(id_imagen)
);

CREATE TABLE tbl_menu_pagina (
    id_menu INT,
    id_pagina INT,
    PRIMARY KEY (id_menu, id_pagina),
    FOREIGN KEY (id_menu) REFERENCES tbl_menu(id_menu),
    FOREIGN KEY (id_pagina) REFERENCES tbl_pagina(id_pagina)
);

CREATE TABLE tbl_pagina_encabezado (
    id_pagina INT,
    id_encabezado INT,
    PRIMARY KEY (id_pagina, id_encabezado),
    FOREIGN KEY (id_pagina) REFERENCES tbl_pagina(id_pagina),
    FOREIGN KEY (id_encabezado) REFERENCES tbl_encabezado(id_encabezado)
);