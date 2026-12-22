CREATE TABLE works (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255),
    release_date DATE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reaction_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    work_id INT NOT NULL,
    comment TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (work_id)
        REFERENCES works(id)
        ON DELETE CASCADE
);

CREATE TABLE reaction_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    reaction VARCHAR(32) NOT NULL,

    FOREIGN KEY (post_id)
        REFERENCES reaction_posts(id)
        ON DELETE CASCADE
);