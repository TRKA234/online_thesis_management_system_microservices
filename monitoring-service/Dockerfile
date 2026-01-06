FROM python:3.10-alpine

WORKDIR /app

# Install system dependencies
RUN apk add --no-cache gcc musl-dev libffi-dev

# Copy requirements
COPY requirements.txt .

# Install Python dependencies
RUN pip install --no-cache-dir -r requirements.txt

# Copy application files
COPY . .

# Expose port
EXPOSE 8084

# Start the application
CMD ["uvicorn", "src.main:app", "--host", "0.0.0.0", "--port", "8084"]

