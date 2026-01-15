// Load environment variables (with fallback to system env)
require("dotenv").config({ path: require('path').resolve(__dirname, '../.env') });
require("dotenv").config(); // Also load from system environment

const express = require("express");
const cors = require("cors");
const connectDB = require("./config/database");
const guidanceRoutes = require("./routes/guidanceRoutes");

const app = express();
const PORT = process.env.PORT || 8083;

// Connect to MongoDB
connectDB();

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Health check endpoint
app.get("/health", (req, res) => {
  res.status(200).json({ status: "ok", service: "guidance-service" });
});

// Web UI route
app.get("/web", (req, res) => {
  res.send(`
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Guidance Service - Thesis Management</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            h1 { color: #333; text-align: center; }
            .section { margin-bottom: 30px; }
            .section h2 { color: #555; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background-color: #007bff; color: white; }
            tr:hover { background-color: #f8f9fa; }
            .status { padding: 4px 8px; border-radius: 4px; font-size: 0.9em; }
            .status.true { background-color: #28a745; color: white; }
            .status.false { background-color: #dc3545; color: white; }
            .refresh-btn { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-bottom: 20px; }
            .refresh-btn:hover { background-color: #0056b3; }
            .messages { margin-top: 10px; max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9; }
            .message { margin-bottom: 10px; padding: 8px; border-radius: 4px; }
            .message.student { background-color: #e3f2fd; border-left: 4px solid #2196f3; }
            .message.lecturer { background-color: #f3e5f5; border-left: 4px solid #9c27b0; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🎓 Guidance Service Dashboard</h1>
            <button class="refresh-btn" onclick="loadData()">🔄 Refresh Data</button>

            <div class="section">
                <h2>📚 Guidance Sessions</h2>
                <table id="sessionsTable">
                    <thead>
                        <tr>
                            <th>Session ID</th>
                            <th>Title</th>
                            <th>Submission ID</th>
                            <th>Student ID</th>
                            <th>Lecturer ID</th>
                            <th>Verified</th>
                            <th>Created At</th>
                            <th>Messages</th>
                        </tr>
                    </thead>
                    <tbody id="sessionsBody">
                        <tr><td colspan="8">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            async function loadData() {
                try {
                    const response = await fetch('/sessions');
                    const sessions = await response.json();
                    
                    // Handle both array and object with data property
                    const sessionsList = Array.isArray(sessions) ? sessions : (sessions.data || []);

                    const sessionsBody = document.getElementById('sessionsBody');
                    sessionsBody.innerHTML = sessionsList.map(session => {
                        const messagesHtml = session.messages && session.messages.length > 0
                            ? session.messages.map(msg => 
                                \`<div class="message \${msg.sender_role.toLowerCase()}">
                                    <strong>\${msg.sender_name} (\${msg.sender_role}):</strong> \${msg.content}
                                    <br><small>\${new Date(msg.created_at).toLocaleString()}</small>
                                </div>\`
                              ).join('')
                            : 'No messages';

                        return \`
                            <tr>
                                <td>\${session._id}</td>
                                <td>\${session.title}</td>
                                <td>\${session.submission_id}</td>
                                <td>\${session.student_id}</td>
                                <td>\${session.lecturer_id}</td>
                                <td><span class="status \${session.verified}">\${session.verified ? 'Verified' : 'Pending'}</span></td>
                                <td>\${new Date(session.created_at).toLocaleString()}</td>
                                <td><div class="messages">\${messagesHtml}</div></td>
                            </tr>
                        \`;
                    }).join('');

                } catch (error) {
                    console.error('Error loading data:', error);
                    document.getElementById('sessionsBody').innerHTML = '<tr><td colspan="8">Error loading data</td></tr>';
                }
            }

            // Load data on page load
            loadData();
        </script>
    </body>
    </html>
  `);
});

// API routes
app.use("/", guidanceRoutes);

// Error handling middleware
app.use((err, req, res, next) => {
  console.error("Error:", err);
  res.status(500).json({
    error: "Internal server error",
    message: err.message,
  });
});

// 404 handler
app.use((req, res) => {
  res.status(404).json({ error: "Route not found" });
});

// Start server
app.listen(PORT, () => {
  console.log(`Guidance Service running on port ${PORT}`);
});

// Graceful shutdown
process.on("SIGTERM", () => {
  console.log("SIGTERM signal received: closing HTTP server");
  process.exit(0);
});

process.on("SIGINT", () => {
  console.log("SIGINT signal received: closing HTTP server");
  process.exit(0);
});
