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
app.include_router(monitoring.router, tags=["monitoring"])

@app.get("/")
async def root():
    return {
        "service": "monitoring-service",
        "version": "1.0.0",
        "endpoints": {
            "health": "/health",
            "global_stats": "/stats/global",
            "student_risk": "/stats/risk/{student_id}?submission_id={submission_id}"
        }
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8084)

