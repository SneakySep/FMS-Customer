# 1. Base image sa Python
FROM python:3.12-slim

# Iwasan ang interactive prompts at i-flush agad ang logs
ENV DEBIAN_FRONTEND=noninteractive
ENV PYTHONUNBUFFERED=1

# 2. Working directory
WORKDIR /app

# 3. Kopyahin ang requirements.txt at i-install
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# 4. Kopyahin ang buong backend application code
COPY . .

# 5. Expose port 8000 para sa FastAPI
EXPOSE 8000

# 6. Patakbuhin ang FastAPI gamit ang Uvicorn
CMD ["uvicorn", "app.main:app", "--host", "0.0.0.0", "--port", "8000"]
