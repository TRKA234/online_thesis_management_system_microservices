const guidanceService = require("../services/guidanceService");
const axios = require("axios");

// Helper function to validate token with auth service
async function validateToken(token) {
  try {
    const authServiceUrl =
      process.env.AUTH_SERVICE_URL || "http://auth-service:8081";
    const response = await axios.post(
      `${authServiceUrl}/api/auth/validate-token`,
      {
        token: token,
      }
    );

    if (response.data.valid && response.data.user) {
      return response.data.user;
    }
    return null;
  } catch (error) {
    console.error("Token validation error:", error.message);
    return null;
  }
}

// Helper to extract token from header
function extractToken(req) {
  const authHeader = req.headers.authorization;
  if (!authHeader || !authHeader.startsWith("Bearer ")) {
    return null;
  }
  return authHeader.substring(7);
}

class GuidanceController {
  async getAllSessions(req, res) {
    try {
      const sessions = await guidanceService.getAllSessions();
      res.status(200).json(sessions);
    } catch (error) {
      res.status(500).json({ error: error.message });
    }
  }

  async createSession(req, res) {
    try {
      const token = extractToken(req);
      if (!token) {
        return res.status(401).json({ error: "Authorization token required" });
      }

      const user = await validateToken(token);
      if (!user) {
        return res.status(401).json({ error: "Invalid or expired token" });
      }

      const { submission_id, lecturer_id, title } = req.body;

      if (!submission_id || !lecturer_id) {
        return res
          .status(400)
          .json({ error: "submission_id and lecturer_id are required" });
      }

      const session = await guidanceService.createSession(
        submission_id,
        user.id,
        lecturer_id,
        title
      );

      res.status(201).json({
        message: "Guidance session created successfully",
        data: session,
      });
    } catch (error) {
      res.status(500).json({ error: error.message });
    }
  }

  async addMessage(req, res) {
    try {
      const token = extractToken(req);
      if (!token) {
        return res.status(401).json({ error: "Authorization token required" });
      }

      const user = await validateToken(token);
      if (!user) {
        return res.status(401).json({ error: "Invalid or expired token" });
      }

      const { session_id, content, files } = req.body;

      if (!session_id || !content) {
        return res
          .status(400)
          .json({ error: "session_id and content are required" });
      }

      const session = await guidanceService.addMessage(
        session_id,
        user.id,
        user.identity_number || user.name,
        user.role,
        content,
        files || []
      );

      res.status(200).json({
        message: "Message added successfully",
        data: session,
      });
    } catch (error) {
      res.status(500).json({ error: error.message });
    }
  }

  async getSessionsBySubmission(req, res) {
    try {
      const { submission_id } = req.params;

      if (!submission_id) {
        return res.status(400).json({ error: "submission_id is required" });
      }

      const sessions = await guidanceService.getSessionsBySubmissionId(
        submission_id
      );

      res.status(200).json({
        message: "Sessions retrieved successfully",
        data: sessions,
      });
    } catch (error) {
      res.status(500).json({ error: error.message });
    }
  }

  async getSession(req, res) {
    try {
      const { session_id } = req.params;

      if (!session_id) {
        return res.status(400).json({ error: "session_id is required" });
      }

      const session = await guidanceService.getSessionById(session_id);

      res.status(200).json({
        message: "Session retrieved successfully",
        data: session,
      });
    } catch (error) {
      if (error.message === "Guidance session not found") {
        return res.status(404).json({ error: error.message });
      }
      res.status(500).json({ error: error.message });
    }
  }

  async verifySession(req, res) {
    try {
      const token = extractToken(req);
      if (!token) {
        return res.status(401).json({ error: "Authorization token required" });
      }

      const user = await validateToken(token);
      if (!user) {
        return res.status(401).json({ error: "Invalid or expired token" });
      }

      // Only lecturers and kaprodi can verify
      if (user.role !== "Dosen" && user.role !== "Kaprodi") {
        return res
          .status(403)
          .json({ error: "Only lecturers can verify sessions" });
      }

      const { session_id } = req.params;

      if (!session_id) {
        return res.status(400).json({ error: "session_id is required" });
      }

      const session = await guidanceService.verifySession(session_id, user.id);

      res.status(200).json({
        message: "Session verified successfully",
        data: session,
      });
    } catch (error) {
      if (error.message === "Guidance session not found") {
        return res.status(404).json({ error: error.message });
      }
      res.status(500).json({ error: error.message });
    }
  }
}

module.exports = new GuidanceController();
