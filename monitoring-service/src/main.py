from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from src.routers import monitoring

app = FastAPI(
    title="Monitoring Service",
    description="Academic Monitoring & Analytics Service",
    version="1.0.0"
)

# CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Include routers
app.include_router(monitoring.router, prefix="/stats", tags=["monitoring"])

@app.get("/web")
async def web_ui():
    """Serve the web UI for monitoring dashboard"""
    return """
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Monitoring Service - Thesis Analytics</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
            .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            h1 { color: #333; text-align: center; }
            .section { margin-bottom: 30px; }
            .section h2 { color: #555; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
            .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
            .stat-card { background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; border-left: 4px solid #007bff; }
            .stat-card h3 { margin: 0; color: #333; font-size: 2em; }
            .stat-card p { margin: 5px 0 0 0; color: #666; }
            .chart-container { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; }
            .risk-high { color: #dc3545; }
            .risk-medium { color: #ffc107; }
            .risk-low { color: #28a745; }
            .refresh-btn { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-bottom: 20px; }
            .refresh-btn:hover { background-color: #0056b3; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background-color: #007bff; color: white; }
            tr:hover { background-color: #f8f9fa; }
            .status { padding: 4px 8px; border-radius: 4px; font-size: 0.9em; }
            .status.high { background-color: #dc3545; color: white; }
            .status.medium { background-color: #ffc107; color: #212529; }
            .status.low { background-color: #28a745; color: white; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>📊 Monitoring Service Dashboard</h1>
            <button class="refresh-btn" onclick="loadData()">🔄 Refresh Data</button>

            <div id="loading">Loading dashboard...</div>
            <div id="dashboard" style="display: none;">
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3 id="totalStudents">-</h3>
                        <p>Total Students</p>
                    </div>
                    <div class="stat-card">
                        <h3 id="totalSubmissions">-</h3>
                        <p>Total Submissions</p>
                    </div>
                    <div class="stat-card">
                        <h3 id="graduationRate">-%</h3>
                        <p>Graduation Rate</p>
                    </div>
                    <div class="stat-card">
                        <h3 id="highRisk">-</h3>
                        <p class="risk-high">High Risk Students</p>
                    </div>
                </div>

                <div class="section">
                    <h2>📈 Submission Status Distribution</h2>
                    <div class="chart-container">
                        <canvas id="statusChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <div class="section">
                    <h2>🎯 Milestone Status Distribution</h2>
                    <div class="chart-container">
                        <canvas id="milestoneChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <div class="section">
                    <h2>⚠️ Risk Assessment</h2>
                    <table id="riskTable">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Submission ID</th>
                                <th>Risk Level</th>
                                <th>Risk Score</th>
                                <th>Days Since Last Activity</th>
                                <th>Recommendations</th>
                            </tr>
                        </thead>
                        <tbody id="riskBody">
                            <tr><td colspan="6">Loading risk data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            let statusChart, milestoneChart;

            async function loadData() {
                document.getElementById('loading').style.display = 'block';
                document.getElementById('dashboard').style.display = 'none';

                try {
                    const response = await fetch('/stats/global');
                    const result = await response.json();
                    const data = result.data || result;
                    
                    if (!data || data.error) {
                        throw new Error(data?.error || 'Failed to load data');
                    }

                    // Update stats
                    document.getElementById('totalStudents').textContent = data.total_students || 0;
                    document.getElementById('totalSubmissions').textContent = data.total_submissions || 0;
                    document.getElementById('graduationRate').textContent = data.graduation_rate + '%';
                    document.getElementById('highRisk').textContent = data.risk_distribution?.high_risk || 0;

                    // Update status chart
                    updateStatusChart(data.submission_status_distribution || {});

                    // Update milestone chart
                    updateMilestoneChart(data.milestone_status_distribution || {});

                    // Update risk table
                    updateRiskTable(data.risk_scores || []);

                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('dashboard').style.display = 'block';

                } catch (error) {
                    console.error('Error loading data:', error);
                    document.getElementById('loading').textContent = 'Error loading dashboard data';
                }
            }

            function updateStatusChart(statusData) {
                const ctx = document.getElementById('statusChart').getContext('2d');
                if (statusChart) statusChart.destroy();

                statusChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: Object.keys(statusData),
                        datasets: [{
                            data: Object.values(statusData),
                            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d']
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            }

            function updateMilestoneChart(milestoneData) {
                const ctx = document.getElementById('milestoneChart').getContext('2d');
                if (milestoneChart) milestoneChart.destroy();

                milestoneChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(milestoneData),
                        datasets: [{
                            label: 'Count',
                            data: Object.values(milestoneData),
                            backgroundColor: '#007bff'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }

            function updateRiskTable(riskScores) {
                const tbody = document.getElementById('riskBody');
                tbody.innerHTML = riskScores.map(risk => \`
                    <tr>
                        <td>\${risk.student_id}</td>
                        <td>\${risk.submission_id}</td>
                        <td><span class="status \${risk.risk_level?.toLowerCase()}">\${risk.risk_level}</span></td>
                        <td>\${risk.risk_score || 'N/A'}</td>
                        <td>\${risk.days_since_last_activity || 'N/A'}</td>
                        <td>\${risk.recommendations || 'N/A'}</td>
                    </tr>
                \`).join('');
            }

            // Load data on page load
            loadData();
        </script>
    </body>
    </html>
    """

@app.get("/")
async def root():
    return {
        "service": "monitoring-service",
        "version": "1.0.0",
        "endpoints": {
            "health": "/health",
            "global_stats": "/stats/global",
            "student_risk": "/stats/risk/{student_id}?submission_id={submission_id}",
            "web_ui": "/web",
        }
    }

@app.get("/health")
async def health():
    return {"status": "ok", "service": "monitoring-service"}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8084)

