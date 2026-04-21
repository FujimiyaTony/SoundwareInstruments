

-- Users table (replaces dangky + dangnhap)
CREATE TABLE users (
    id          SERIAL PRIMARY KEY,
    username    VARCHAR(100) NOT NULL UNIQUE,
    email       VARCHAR(200) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT NOW()
);
CREATE UNIQUE INDEX idx_users_email ON users(email);

-- Thêm index cho email nếu cần
CREATE UNIQUE INDEX idx_users_email ON users(email);

-- Orders table
CREATE TABLE orders (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER REFERENCES users(id) ON DELETE SET NULL,
    fullname    VARCHAR(200) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    address     TEXT         NOT NULL,
    total_price BIGINT       NOT NULL,
    status      VARCHAR(50)  DEFAULT 'Chờ xử lý',
    created_at  TIMESTAMP    DEFAULT NOW()
);

-- Order items table
CREATE TABLE order_items (
    id           SERIAL PRIMARY KEY,
    order_id     INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    product_name VARCHAR(300) NOT NULL,
    price        BIGINT  NOT NULL,
    quantity     INTEGER NOT NULL
);

-- Indexes for performance
CREATE INDEX idx_orders_user    ON orders(user_id);
CREATE INDEX idx_items_order    ON order_items(order_id);
CREATE INDEX idx_users_username ON users(username);
CREATE UNIQUE INDEX idx_users_email ON users(email);

