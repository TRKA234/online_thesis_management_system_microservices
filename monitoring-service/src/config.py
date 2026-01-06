import os
from dotenv import load_dotenv

load_dotenv()

# Redis configuration
REDIS_HOST = os.getenv("REDIS_HOST", "localhost")
REDIS_PORT = int(os.getenv("REDIS_PORT", 6379))
REDIS_DB = int(os.getenv("REDIS_DB", 0))
CACHE_TTL = int(os.getenv("CACHE_TTL", 300))  # 5 minutes

# External service URLs
SUBMISSION_SERVICE_URL = os.getenv("SUBMISSION_SERVICE_URL", "http://submission-service:8082")
GUIDANCE_SERVICE_URL = os.getenv("GUIDANCE_SERVICE_URL", "http://guidance-service:8083")
AUTH_SERVICE_URL = os.getenv("AUTH_SERVICE_URL", "http://auth-service:8081")

# Risk calculation
RISK_THRESHOLD_DAYS = int(os.getenv("RISK_THRESHOLD_DAYS", 14))

