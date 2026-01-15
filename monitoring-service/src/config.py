import os
from dotenv import load_dotenv
from pathlib import Path

# Load .env file if exists, otherwise use environment variables from docker-compose
env_path = Path(__file__).parent.parent / '.env'
if env_path.exists():
    load_dotenv(env_path)
else:
    # In Docker, environment variables are set via docker-compose.yml
    load_dotenv()  # This will use system environment variables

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

