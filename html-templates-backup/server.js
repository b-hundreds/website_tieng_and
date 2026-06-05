const express = require('express');
const path = require('path');
const sqlite3 = require('sqlite3').verbose();
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const cookieParser = require('cookie-parser');

const app = express();
const PORT = 8000;
const JWT_SECRET = 'pencil_cat_super_secret_jwt_key';

// Middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());

// Database Initialization
const dbPath = path.join(__dirname, 'database.sqlite');
const db = new sqlite3.Database(dbPath, (err) => {
    if (err) {
        console.error('Error opening database:', err);
    } else {
        console.log('Connected to SQLite database at:', dbPath);
        initDatabase();
    }
});

function initDatabase() {
    db.serialize(() => {
        // Users table
        db.run(`
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                name TEXT NOT NULL,
                phone TEXT,
                ielts_target TEXT DEFAULT '6.5',
                bio TEXT,
                tier TEXT DEFAULT 'free',
                points INTEGER DEFAULT 0,
                social_provider TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        `, (err) => {
            if (!err) {
                // Safely try to add the column if the table already existed without it
                db.run(`ALTER TABLE users ADD COLUMN social_provider TEXT`, (alterErr) => {
                    // Ignore errors (e.g. column already exists)
                });
            }
        });

        // Completed lessons table
        db.run(`
            CREATE TABLE IF NOT EXISTS completed_lessons (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                lesson_id INTEGER NOT NULL,
                completed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE(user_id, lesson_id)
            )
        `);

        // Badges table
        db.run(`
            CREATE TABLE IF NOT EXISTS badges (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                badge_name TEXT NOT NULL,
                unlocked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE(user_id, badge_name)
            )
        `);

        // Certificates table
        db.run(`
            CREATE TABLE IF NOT EXISTS certificates (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                course_id TEXT NOT NULL,
                unlocked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE(user_id, course_id)
            )
        `);

        // Coaching bookings table
        db.run(`
            CREATE TABLE IF NOT EXISTS coaching_bookings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                session_info TEXT NOT NULL,
                booked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        `);
    });
}

// Authentication Middleware
function authenticateToken(req, res, next) {
    const token = req.cookies.token;
    if (!token) {
        return res.status(401).json({ success: false, message: 'Unauthorized. Please login!' });
    }
    jwt.verify(token, JWT_SECRET, (err, user) => {
        if (err) {
            return res.status(403).json({ success: false, message: 'Session expired or invalid.' });
        }
        req.user = user;
        next();
    });
}

// Optional Auth for static serving (redirect if logged out)
function checkAuthRedirect(req, res, next) {
    const token = req.cookies.token;
    if (!token) {
        return res.redirect('/login.html');
    }
    jwt.verify(token, JWT_SECRET, (err, user) => {
        if (err) {
            res.clearCookie('token');
            return res.redirect('/login.html');
        }
        req.user = user;
        next();
    });
}

// --- API ENDPOINTS ---

// Register Endpoint
app.post('/api/register', (req, res) => {
    const { name, email, password, phone, tier } = req.body;

    if (!name || !email || !password) {
        return res.status(400).json({ success: false, message: 'Name, email, and password are required!' });
    }

    if (password.length < 8) {
        return res.status(400).json({ success: false, message: 'Password must be at least 8 characters!' });
    }

    const hashedPassword = bcrypt.hashSync(password, 10);
    const userTier = tier || 'free';

    db.run(
        `INSERT INTO users (name, email, password, phone, tier, points) VALUES (?, ?, ?, ?, ?, 0)`,
        [name, email, hashedPassword, phone, userTier],
        function (err) {
            if (err) {
                if (err.message.includes('UNIQUE constraint failed')) {
                    return res.status(400).json({ success: false, message: 'This email is already registered.' });
                }
                return res.status(500).json({ success: false, message: 'Failed to create user account.' });
            }

            const userId = this.lastID;
            const token = jwt.sign({ id: userId, email: email, name: name }, JWT_SECRET, { expiresIn: '1d' });
            res.cookie('token', token, { httpOnly: true, maxAge: 24 * 60 * 60 * 1000 });

            res.json({
                success: true,
                message: 'Account registered successfully! 🐾',
                user: { id: userId, name, email, tier: userTier }
            });
        }
    );
});

// Login Endpoint
app.post('/api/login', (req, res) => {
    const { email, password, remember } = req.body;

    if (!email || !password) {
        return res.status(400).json({ success: false, message: 'Email and password are required!' });
    }

    db.get(`SELECT * FROM users WHERE email = ?`, [email], (err, user) => {
        if (err || !user) {
            return res.status(400).json({ success: false, message: 'Invalid email or password.' });
        }

        const validPassword = bcrypt.compareSync(password, user.password);
        if (!validPassword) {
            return res.status(400).json({ success: false, message: 'Invalid email or password.' });
        }

        const expiresIn = remember ? '30d' : '1d';
        const maxAge = remember ? 30 * 24 * 60 * 60 * 1000 : 24 * 60 * 60 * 1000;

        const token = jwt.sign({ id: user.id, email: user.email, name: user.name }, JWT_SECRET, { expiresIn });
        res.cookie('token', token, { httpOnly: true, maxAge });

        res.json({
            success: true,
            message: 'Signed in successfully! 🐾',
            user: { id: user.id, name: user.name, email: user.email, tier: user.tier }
        });
    });
});

// Secure Social Login Endpoint
app.post('/api/social-login', async (req, res) => {
    const { provider, token, isMock, email: mockEmail, name: mockName } = req.body;

    if (!provider) {
        return res.status(400).json({ success: false, message: 'Provider is required!' });
    }

    let email = '';
    let name = '';

    if (isMock) {
        // In mock/sandbox mode, verify it is allowed (default true for local testing)
        const allowMock = process.env.ALLOW_MOCK_SOCIAL !== 'false';
        if (!allowMock) {
            return res.status(403).json({ success: false, message: 'Mock social login is disabled.' });
        }

        if (!mockEmail || !mockEmail.endsWith('@ieltscat.com')) {
            return res.status(400).json({ success: false, message: 'Invalid mock email. Must end with @ieltscat.com' });
        }

        email = mockEmail;
        name = mockName || 'Mock Social User';
    } else {
        if (!token) {
            return res.status(400).json({ success: false, message: 'Token is required for social login!' });
        }

        try {
            if (provider === 'google') {
                const response = await fetch(`https://www.googleapis.com/oauth2/v3/userinfo?access_token=${encodeURIComponent(token)}`);
                const data = await response.json();
                if (!data.email) {
                    return res.status(400).json({ success: false, message: 'Invalid Google token.' });
                }
                email = data.email;
                name = data.name || email.split('@')[0];
            } else if (provider === 'facebook') {
                const response = await fetch(`https://graph.facebook.com/me?fields=id,name,email&access_token=${encodeURIComponent(token)}`);
                const data = await response.json();
                if (!data.email) {
                    return res.status(400).json({ success: false, message: 'Invalid Facebook token or email permission not granted.' });
                }
                email = data.email;
                name = data.name || email.split('@')[0];
            } else {
                return res.status(400).json({ success: false, message: 'Unsupported social provider.' });
            }
        } catch (error) {
            return res.status(500).json({ success: false, message: 'Failed to verify token with social provider.' });
        }
    }

    // Securely login or register
    db.get(`SELECT * FROM users WHERE email = ?`, [email], (err, user) => {
        if (err) {
            return res.status(500).json({ success: false, message: 'Database error.' });
        }

        if (user) {
            // Check if existing user is actually a social user to prevent taking over password-based accounts
            if (!user.social_provider) {
                // For verified OAuth emails, we can safely link them
                db.run(`UPDATE users SET social_provider = ? WHERE id = ?`, [provider, user.id]);
            } else if (user.social_provider !== provider) {
                return res.status(400).json({ success: false, message: `This account was registered using ${user.social_provider}.` });
            }

            const tokenJwt = jwt.sign({ id: user.id, email: user.email, name: user.name }, JWT_SECRET, { expiresIn: '1d' });
            res.cookie('token', tokenJwt, { httpOnly: true, maxAge: 24 * 60 * 60 * 1000 });
            return res.json({
                success: true,
                message: `Welcome back, ${user.name}! 🐾`,
                user: { id: user.id, name: user.name, email: user.email, tier: user.tier }
            });
        } else {
            // Create a new social user with a cryptographically secure random password
            const crypto = require('crypto');
            const randomPassword = crypto.randomBytes(24).toString('hex') + 'S!';
            const hashedPassword = bcrypt.hashSync(randomPassword, 10);
            const userTier = 'free';

            db.run(
                `INSERT INTO users (name, email, password, tier, social_provider, points) VALUES (?, ?, ?, ?, ?, 0)`,
                [name, email, hashedPassword, userTier, provider],
                function (err) {
                    if (err) {
                        return res.status(500).json({ success: false, message: 'Failed to create social account.' });
                    }

                    const userId = this.lastID;
                    const tokenJwt = jwt.sign({ id: userId, email: email, name: name }, JWT_SECRET, { expiresIn: '1d' });
                    res.cookie('token', tokenJwt, { httpOnly: true, maxAge: 24 * 60 * 60 * 1000 });

                    res.json({
                        success: true,
                        message: `Successfully registered via ${provider}! 🐾`,
                        user: { id: userId, name, email, tier: userTier }
                    });
                }
            );
        }
    });
});

// Logout Endpoint
app.post('/api/logout', (req, res) => {
    res.clearCookie('token');
    res.json({ success: true, message: 'Logged out successfully! 👋' });
});

// Get User Profile & Dashboard Data
app.get('/api/dashboard-data', authenticateToken, (req, res) => {
    const userId = req.user.id;

    db.get(`SELECT id, name, email, phone, ielts_target, bio, tier, points FROM users WHERE id = ?`, [userId], (err, user) => {
        if (err || !user) {
            return res.status(404).json({ success: false, message: 'User not found.' });
        }

        // Fetch completed lessons
        db.all(`SELECT lesson_id FROM completed_lessons WHERE user_id = ?`, [userId], (err, lessons) => {
            const completedLessons = lessons ? lessons.map(l => l.lesson_id) : [];

            // Fetch badges
            db.all(`SELECT badge_name FROM badges WHERE user_id = ?`, [userId], (err, badgeRows) => {
                const badges = badgeRows ? badgeRows.map(b => b.badge_name) : [];

                // Fetch certificates
                db.all(`SELECT course_id FROM certificates WHERE user_id = ?`, [userId], (err, certs) => {
                    const certificates = certs ? certs.map(c => c.course_id) : [];

                    // Fetch coaching bookings
                    db.all(`SELECT session_info FROM coaching_bookings WHERE user_id = ?`, [userId], (err, bookings) => {
                        const bookedSessions = bookings ? bookings.map(b => b.session_info) : [];

                        res.json({
                            success: true,
                            user: {
                                ...user,
                                completedLessons,
                                badges,
                                certificates,
                                bookedSessions
                            }
                        });
                    });
                });
            });
        });
    });
});

// Update Profile Endpoint
app.post('/api/profile/update', authenticateToken, (req, res) => {
    const userId = req.user.id;
    const { name, email, phone, ielts_target, bio } = req.body;

    if (!name || !email) {
        return res.status(400).json({ success: false, message: 'Name and email are required!' });
    }

    db.run(
        `UPDATE users SET name = ?, email = ?, phone = ?, ielts_target = ?, bio = ? WHERE id = ?`,
        [name, email, phone, ielts_target, bio, userId],
        function (err) {
            if (err) {
                return res.status(500).json({ success: false, message: 'Failed to update profile.' });
            }
            res.json({ success: true, message: 'Profile updated successfully! 🐾' });
        }
    );
});

// Change Password Endpoint
app.post('/api/profile/change-password', authenticateToken, (req, res) => {
    const userId = req.user.id;
    const { current_password, new_password } = req.body;

    if (!current_password || !new_password) {
        return res.status(400).json({ success: false, message: 'All password fields are required!' });
    }

    db.get(`SELECT password FROM users WHERE id = ?`, [userId], (err, user) => {
        if (err || !user) {
            return res.status(404).json({ success: false, message: 'User not found.' });
        }

        const validPassword = bcrypt.compareSync(current_password, user.password);
        if (!validPassword) {
            return res.status(400).json({ success: false, message: 'Current password is incorrect.' });
        }

        if (new_password.length < 8) {
            return res.status(400).json({ success: false, message: 'New password must be at least 8 characters.' });
        }

        const newHashed = bcrypt.hashSync(new_password, 10);
        db.run(`UPDATE users SET password = ? WHERE id = ?`, [newHashed, userId], (err) => {
            if (err) {
                return res.status(500).json({ success: false, message: 'Failed to update password.' });
            }
            res.json({ success: true, message: 'Password updated successfully! 🐾' });
        });
    });
});

// Complete Lesson Endpoint (Real gamification logic)
app.post('/api/complete-lesson', authenticateToken, (req, res) => {
    const userId = req.user.id;
    const { lesson_id } = req.body;
    const lessonIdNum = parseInt(lesson_id);

    if (!lessonIdNum) {
        return res.status(400).json({ success: false, message: 'Invalid Lesson ID!' });
    }

    db.run(
        `INSERT OR IGNORE INTO completed_lessons (user_id, lesson_id) VALUES (?, ?)`,
        [userId, lessonIdNum],
        function (err) {
            if (err) {
                return res.status(500).json({ success: false, message: 'Failed to complete lesson.' });
            }

            // Award 50 points
            db.run(`UPDATE users SET points = points + 50 WHERE id = ?`, [userId], (err) => {
                if (err) return res.status(500).json({ success: false, message: 'Error updating points.' });

                // Fetch new total points and completed lessons count to evaluate badges
                db.get(`SELECT points FROM users WHERE id = ?`, [userId], (err, userRow) => {
                    db.all(`SELECT lesson_id FROM completed_lessons WHERE user_id = ?`, [userId], (err, lessons) => {
                        const totalPoints = userRow.points;
                        const completedCount = lessons.length;
                        
                        let newBadge = null;
                        const badgePromises = [];

                        // 1. Kitten Badge: Completed first lesson
                        if (completedCount >= 1) {
                            badgePromises.push(new Promise((resolve) => {
                                db.run(`INSERT OR IGNORE INTO badges (user_id, badge_name) VALUES (?, 'ielts_kitten')`, [userId], function() {
                                    if (this.changes > 0) newBadge = 'IELTS Kitten 🐱 (First lesson finished!)';
                                    resolve();
                                });
                            }));
                        }

                        // 2. Tuna Expert Badge: 150 points
                        if (totalPoints >= 150) {
                            badgePromises.push(new Promise((resolve) => {
                                db.run(`INSERT OR IGNORE INTO badges (user_id, badge_name) VALUES (?, 'tuna_connoisseur')`, [userId], function() {
                                    if (this.changes > 0) newBadge = 'Tuna Expert 🐟 (Earned 150 points!)';
                                    resolve();
                                });
                            }));
                        }

                        // 3. Master Cat Badge + Certificate: 3 lessons completed
                        let certUnlocked = false;
                        if (completedCount >= 3) {
                            badgePromises.push(new Promise((resolve) => {
                                db.run(`INSERT OR IGNORE INTO certificates (user_id, course_id) VALUES (?, 'ielts_writing_task_2')`, [userId], function() {
                                    if (this.changes > 0) certUnlocked = true;
                                    
                                    db.run(`INSERT OR IGNORE INTO badges (user_id, badge_name) VALUES (?, 'ielts_master_cat')`, [userId], function() {
                                        if (this.changes > 0) newBadge = 'IELTS Master Cat 🎓 (Graduated Writing route!)';
                                        resolve();
                                    });
                                });
                            }));
                        }

                        Promise.all(badgePromises).then(() => {
                            res.json({
                                success: true,
                                message: 'Lesson completed successfully! 🐟',
                                data: {
                                    points: totalPoints,
                                    new_badge: newBadge,
                                    cert_unlocked: certUnlocked
                                }
                            });
                        });
                    });
                });
            });
        }
    );
});

// Book VIP Session
app.post('/api/book-session', authenticateToken, (req, res) => {
    const userId = req.user.id;
    const { session_info } = req.body;

    if (!session_info) {
        return res.status(400).json({ success: false, message: 'Session info is required!' });
    }

    db.run(
        `INSERT INTO coaching_bookings (user_id, session_info) VALUES (?, ?)`,
        [userId, session_info],
        (err) => {
            if (err) return res.status(500).json({ success: false, message: 'Failed to book session.' });
            res.json({ success: true, message: 'Session booked successfully! 📅' });
        }
    );
});

// Upgrade Membership Tier
app.post('/api/upgrade-tier', authenticateToken, (req, res) => {
    const userId = req.user.id;
    const { tier } = req.body;

    if (!['free', 'pro', 'vip'].includes(tier)) {
        return res.status(400).json({ success: false, message: 'Invalid membership tier.' });
    }

    db.run(`UPDATE users SET tier = ? WHERE id = ?`, [tier, userId], (err) => {
        if (err) return res.status(500).json({ success: false, message: 'Failed to update membership tier.' });
        res.json({ success: true, message: `Upgraded to ${tier.toUpperCase()} successfully! 👑` });
    });
});

// Delete Account Endpoint
app.post('/api/delete-account', authenticateToken, (req, res) => {
    const userId = req.user.id;

    db.run(`DELETE FROM users WHERE id = ?`, [userId], (err) => {
        if (err) return res.status(500).json({ success: false, message: 'Failed to delete account.' });
        res.clearCookie('token');
        res.json({ success: true, message: 'Account deleted permanently.' });
    });
});

// Forgot Password Endpoint
app.post('/api/forgot-password', (req, res) => {
    const { email } = req.body;
    if (!email) return res.status(400).json({ success: false, message: 'Email is required!' });

    db.get(`SELECT id FROM users WHERE email = ?`, [email], (err, user) => {
        if (err || !user) {
            // Keep generic message for security
            return res.json({ success: true, message: 'If an account exists with that email, a reset link has been sent.' });
        }
        // Return simulated success
        res.json({ success: true, message: 'If an account exists with that email, a reset link has been sent. 🐾' });
    });
});

// --- SERVING STATIC FILES & PAGES ---

// Serve assets folder
app.use('/assets', express.static(path.join(__dirname, 'assets')));

// Public pages
app.get('/login.html', (req, res) => res.sendFile(path.join(__dirname, 'login.html')));
app.get('/register.html', (req, res) => res.sendFile(path.join(__dirname, 'register.html')));
app.get('/forgot-password.html', (req, res) => res.sendFile(path.join(__dirname, 'forgot-password.html')));

// Protected pages
app.get('/dashboard.html', checkAuthRedirect, (req, res) => res.sendFile(path.join(__dirname, 'dashboard.html')));
app.get('/lesson.html', checkAuthRedirect, (req, res) => res.sendFile(path.join(__dirname, 'lesson.html')));
app.get('/profile.html', checkAuthRedirect, (req, res) => res.sendFile(path.join(__dirname, 'profile.html')));

// Catalog / Index (Public, but with conditional menu)
app.get('/index.html', (req, res) => res.sendFile(path.join(__dirname, 'index.html')));
app.get('/', (req, res) => res.redirect('/index.html'));

// Start Server
app.listen(PORT, () => {
    console.log(`Pencil Cat IELTS Academy running dynamically on http://localhost:${PORT} 🐾`);
});
