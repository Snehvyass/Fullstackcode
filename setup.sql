CREATE TABLE IF NOT EXISTS books (
    book_id        INT AUTO_INCREMENT PRIMARY KEY,
    book_title     VARCHAR(255) NOT NULL,
    author         VARCHAR(255) NOT NULL,
    description    TEXT NOT NULL,
    genre          VARCHAR(50) NOT NULL,
    published_year INT NOT NULL,
    rating         DECIMAL(3,1) NOT NULL
);

INSERT INTO books (book_title, author, description, genre, published_year, rating) VALUES
('1984', 'George Orwell', 'A dystopian novel about a totalitarian society where Big Brother watches everything.', 'Sci-Fi', 1949, 9.0),
('To Kill a Mockingbird', 'Harper Lee', 'A story of racial injustice and childhood innocence in the American South.', 'Classic', 1960, 9.2),
('The Great Gatsby', 'F. Scott Fitzgerald', 'A tale of wealth, love and the American Dream in the 1920s.', 'Classic', 1925, 8.1),
('Dune', 'Frank Herbert', 'An epic sci-fi saga set on a desert planet with political and ecological themes.', 'Sci-Fi', 1965, 9.1),
('Harry Potter and the Philosopher Stone', 'J.K. Rowling', 'A young boy discovers he is a wizard and attends a school of magic.', 'Fantasy', 1997, 8.9);
