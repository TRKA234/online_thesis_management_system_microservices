from fastapi import APIRouter, HTTPException, Query
from src.services.data_aggregator import data_aggregator
from src.services.redis_service import redis_service

router = APIRouter()

@router.get("/global")
async def get_global_stats():
    """Get global statistics with Redis caching"""
    cache_key = "global_stats"
    
    # Try to get from cache
    cached_data = redis_service.get(cache_key)
    if cached_data:
        return {
            "data": cached_data,
            "cached": True
        }
    
    # If not in cache, fetch and cache
    stats = data_aggregator.get_global_stats()
    redis_service.set(cache_key, stats)
    
    return {
        "data": stats,
        "cached": False
    }

@router.get("/risk/{student_id}")
async def get_student_risk(student_id: str, submission_id: str = Query(..., description="Submission ID")):
    """Get risk score for a specific student"""
    cache_key = f"risk_score:{student_id}:{submission_id}"
    
    # Try to get from cache
    cached_data = redis_service.get(cache_key)
    if cached_data:
        return {
            "data": cached_data,
            "cached": True
        }
    
    # Calculate risk score
    risk_data = data_aggregator.calculate_student_risk_score(student_id, submission_id)
    redis_service.set(cache_key, risk_data)
    
    return {
        "data": risk_data,
        "cached": False
    }

@router.delete("/cache/clear")
async def clear_cache():
    """Clear all cached data (admin endpoint)"""
    # In a real implementation, you'd want to clear specific patterns
    # For now, we'll just return success
    return {"message": "Cache clear requested. Note: This is a simplified implementation."}
