const GuidanceSession = require("../models/GuidanceSession");

class GuidanceService {
  async createSession(
    submissionId,
    studentId,
    lecturerId,
    title = "Guidance Session"
  ) {
    try {
      const session = new GuidanceSession({
        submission_id: submissionId,
        student_id: studentId,
        lecturer_id: lecturerId,
        title: title,
        messages: [],
        verified: false,
      });

      await session.save();
      return session;
    } catch (error) {
      throw new Error(`Failed to create guidance session: ${error.message}`);
    }
  }

  async addMessage(
    sessionId,
    senderId,
    senderName,
    senderRole,
    content,
    files = []
  ) {
    try {
      const session = await GuidanceSession.findById(sessionId);
      if (!session) {
        throw new Error("Guidance session not found");
      }

      const message = {
        sender_id: senderId,
        sender_name: senderName,
        sender_role: senderRole,
        content: content,
        files: files,
        created_at: new Date(),
      };

      session.messages.push(message);
      await session.save();

      return session;
    } catch (error) {
      throw new Error(`Failed to add message: ${error.message}`);
    }
  }

  async getSessionsBySubmissionId(submissionId) {
    try {
      const sessions = await GuidanceSession.find({
        submission_id: submissionId,
      })
        .sort({ created_at: -1 })
        .exec();

      return sessions;
    } catch (error) {
      throw new Error(`Failed to fetch sessions: ${error.message}`);
    }
  }

  async getSessionById(sessionId) {
    try {
      const session = await GuidanceSession.findById(sessionId);
      if (!session) {
        throw new Error("Guidance session not found");
      }
      return session;
    } catch (error) {
      throw new Error(`Failed to fetch session: ${error.message}`);
    }
  }

  async verifySession(sessionId, verifiedBy) {
    try {
      const session = await GuidanceSession.findById(sessionId);
      if (!session) {
        throw new Error("Guidance session not found");
      }

      session.verified = true;
      session.verified_by = verifiedBy;
      session.verified_at = new Date();

      await session.save();
      return session;
    } catch (error) {
      throw new Error(`Failed to verify session: ${error.message}`);
    }
  }

  async getAllSessions() {
    try {
      const sessions = await GuidanceSession.find({})
        .sort({ created_at: -1 })
        .exec();

      return sessions;
    } catch (error) {
      throw new Error(`Failed to fetch all sessions: ${error.message}`);
    }
  }

  async getSessionsByStudentId(studentId) {
    try {
      const sessions = await GuidanceSession.find({ student_id: studentId })
        .sort({ created_at: -1 })
        .exec();

      return sessions;
    } catch (error) {
      throw new Error(`Failed to fetch sessions: ${error.message}`);
    }
  }

  async getSessionsByLecturerId(lecturerId) {
    try {
      const sessions = await GuidanceSession.find({ lecturer_id: lecturerId })
        .sort({ created_at: -1 })
        .exec();

      return sessions;
    } catch (error) {
      throw new Error(`Failed to fetch sessions: ${error.message}`);
    }
  }
}

module.exports = new GuidanceService();
