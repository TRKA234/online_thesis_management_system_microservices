import requests
from datetime import datetime, timedelta
from typing import Dict, List, Any
from src.config import (
    SUBMISSION_SERVICE_URL,
    GUIDANCE_SERVICE_URL,
    RISK_THRESHOLD_DAYS
)

class DataAggregator:
    def __init__(self):
        self.submission_url = SUBMISSION_SERVICE_URL
        self.guidance_url = GUIDANCE_SERVICE_URL

    def fetch_submissions(self) -> List[Dict[str, Any]]:
        """Fetch all submissions from submission service"""
        try:
            # Note: In a real implementation, you'd have an endpoint to fetch all submissions
            # For now, we'll assume we can get them via a list endpoint
            response = requests.get(f"{self.submission_url}/submissions", timeout=10)
            if response.status_code == 200:
                return response.json().get("data", [])
            return []
        except Exception as e:
            print(f"Error fetching submissions: {e}")
            return []

    def fetch_guidance_sessions(self, submission_id: str) -> List[Dict[str, Any]]:
        """Fetch guidance sessions for a specific submission"""
        try:
            response = requests.get(
                f"{self.guidance_url}/sessions/submission/{submission_id}",
                timeout=10
            )
            if response.status_code == 200:
                return response.json().get("data", [])
            return []
        except Exception as e:
            print(f"Error fetching guidance sessions: {e}")
            return []

    def calculate_student_risk_score(self, student_id: str, submission_id: str) -> Dict[str, Any]:
        """Calculate risk score for a student based on guidance activity"""
        try:
            sessions = self.fetch_guidance_sessions(submission_id)
            
            if not sessions:
                return {
                    "student_id": student_id,
                    "submission_id": submission_id,
                    "risk_level": "HIGH",
                    "risk_score": 100,
                    "reason": "No guidance sessions found",
                    "last_guidance_date": None
                }

            # Find the most recent verified session
            verified_sessions = [s for s in sessions if s.get("verified", False)]
            
            if not verified_sessions:
                return {
                    "student_id": student_id,
                    "submission_id": submission_id,
                    "risk_level": "MEDIUM",
                    "risk_score": 50,
                    "reason": "No verified guidance sessions",
                    "last_guidance_date": None
                }

            # Get the most recent session date
            latest_session = max(
                verified_sessions,
                key=lambda x: datetime.fromisoformat(x.get("updated_at", x.get("created_at", "")))
            )
            
            last_date_str = latest_session.get("updated_at") or latest_session.get("created_at")
            if last_date_str:
                last_date = datetime.fromisoformat(last_date_str.replace("Z", "+00:00"))
                days_since = (datetime.now() - last_date.replace(tzinfo=None)).days
                
                if days_since > RISK_THRESHOLD_DAYS:
                    return {
                        "student_id": student_id,
                        "submission_id": submission_id,
                        "risk_level": "HIGH",
                        "risk_score": min(100, 50 + (days_since - RISK_THRESHOLD_DAYS) * 5),
                        "reason": f"No guidance activity in {days_since} days",
                        "last_guidance_date": last_date_str
                    }
                else:
                    return {
                        "student_id": student_id,
                        "submission_id": submission_id,
                        "risk_level": "LOW",
                        "risk_score": max(0, 50 - days_since * 2),
                        "reason": f"Active guidance (last session {days_since} days ago)",
                        "last_guidance_date": last_date_str
                    }

            return {
                "student_id": student_id,
                "submission_id": submission_id,
                "risk_level": "MEDIUM",
                "risk_score": 50,
                "reason": "Unable to determine last guidance date",
                "last_guidance_date": None
            }
        except Exception as e:
            print(f"Error calculating risk score: {e}")
            return {
                "student_id": student_id,
                "submission_id": submission_id,
                "risk_level": "UNKNOWN",
                "risk_score": 0,
                "reason": f"Error: {str(e)}",
                "last_guidance_date": None
            }

    def get_global_stats(self) -> Dict[str, Any]:
        """Aggregate global statistics from all services"""
        try:
            submissions = self.fetch_submissions()
            
            # Calculate statistics
            total_students = len(set(s.get("student_id") for s in submissions))
            
            # Count by status
            status_counts = {}
            for submission in submissions:
                status = submission.get("status", "UNKNOWN")
                status_counts[status] = status_counts.get(status, 0) + 1

            # Count milestones by status
            milestone_status_counts = {}
            for submission in submissions:
                milestones = submission.get("milestones", [])
                for milestone in milestones:
                    m_status = milestone.get("status", "UNKNOWN")
                    milestone_status_counts[m_status] = milestone_status_counts.get(m_status, 0) + 1

            # Calculate graduation rate (submissions with all milestones ACC)
            approved_count = 0
            for submission in submissions:
                milestones = submission.get("milestones", [])
                if milestones and all(m.get("status") == "ACC" for m in milestones):
                    approved_count += 1

            graduation_rate = (approved_count / len(submissions) * 100) if submissions else 0

            # Calculate risk scores for all students
            risk_scores = []
            for submission in submissions:
                student_id = submission.get("student_id")
                submission_id = submission.get("ticket_number") or submission.get("id")
                if student_id and submission_id:
                    risk = self.calculate_student_risk_score(student_id, str(submission_id))
                    risk_scores.append(risk)

            high_risk_count = len([r for r in risk_scores if r.get("risk_level") == "HIGH"])
            medium_risk_count = len([r for r in risk_scores if r.get("risk_level") == "MEDIUM"])
            low_risk_count = len([r for r in risk_scores if r.get("risk_level") == "LOW"])

            return {
                "total_students": total_students,
                "total_submissions": len(submissions),
                "graduation_rate": round(graduation_rate, 2),
                "submission_status_distribution": status_counts,
                "milestone_status_distribution": milestone_status_counts,
                "risk_distribution": {
                    "high_risk": high_risk_count,
                    "medium_risk": medium_risk_count,
                    "low_risk": low_risk_count
                },
                "risk_scores": risk_scores,
                "timestamp": datetime.now().isoformat()
            }
        except Exception as e:
            print(f"Error getting global stats: {e}")
            return {
                "error": str(e),
                "total_students": 0,
                "total_submissions": 0,
                "graduation_rate": 0,
                "submission_status_distribution": {},
                "milestone_status_distribution": {},
                "risk_distribution": {
                    "high_risk": 0,
                    "medium_risk": 0,
                    "low_risk": 0
                },
                "timestamp": datetime.now().isoformat()
            }

data_aggregator = DataAggregator()

