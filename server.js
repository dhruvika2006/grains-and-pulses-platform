const express = require('express');
const mysql = require('mysql2');
const bodyParser = require('body-parser');
const multer = require('multer');  // For handling image uploads

const app = express();
const port = 3000;

// Middleware
app.use(bodyParser.json());
app.use(express.static('public')); // Serve static files like images

// MySQL Database Connection
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'your_password',
    database: 'farmer_market'
});

// Connect to database
db.connect((err) => {
    if (err) throw err;
    console.log('Connected to MySQL database');
});

// Farmer Profile API - Get and Post
app.get('/api/farmer/:id', (req, res) => {
    const farmerId = req.params.id;
    const query = 'SELECT * FROM farmers WHERE id = ?';
    db.query(query, [farmerId], (err, result) => {
        if (err) throw err;
        res.json(result[0]);
    });
});

app.post('/api/farmer', (req, res) => {
    const { first_name, last_name, phone_no, email, address, profile_image, location } = req.body;
    const query = `INSERT INTO farmers (first_name, last_name, phone_no, email, address, profile_image, location) 
                   VALUES (?, ?, ?, ?, ?, ?, ?)`;
    db.query(query, [first_name, last_name, phone_no, email, address, profile_image, location], (err, result) => {
        if (err) throw err;
        res.json({ message: 'Farmer profile created successfully', id: result.insertId });
    });
});

// Product API - Get and Post
app.get('/api/products/:farmerId', (req, res) => {
    const farmerId = req.params.farmerId;
    const query = 'SELECT * FROM products WHERE farmer_id = ?';
    db.query(query, [farmerId], (err, result) => {
        if (err) throw err;
        res.json(result);
    });
});

app.post('/api/product', (req, res) => {
    const { farmer_id, product_name, price, stock, unit, image_url } = req.body;
    const query = `INSERT INTO products (farmer_id, product_name, price, stock, unit, image_url) 
                   VALUES (?, ?, ?, ?, ?, ?)`;
    db.query(query, [farmer_id, product_name, price, stock, unit, image_url], (err, result) => {
        if (err) throw err;
        res.json({ message: 'Product added successfully', id: result.insertId });
    });
});

app.listen(port, () => {
    console.log(`Server running on http://localhost:${port}`);
});
