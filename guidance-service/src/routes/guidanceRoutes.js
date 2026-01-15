const express = require("express");
const router = express.Router();
const guidanceController = require("../controllers/guidanceController");

// Get all sessions
router.get("/sessions", (req, res) =>
  guidanceController.getAllSessions(req, res)
);

// Create a new guidance session
router.post("/sessions", (req, res) =>
  guidanceController.createSession(req, res)
);

// Add a message to a session
router.post("/sessions/:session_id/messages", (req, res) => {
  req.params.session_id = req.params.session_id;
  guidanceController.addMessage(req, res);
});

// Get sessions by submission ID
router.get("/sessions/submission/:submission_id", (req, res) => {
  guidanceController.getSessionsBySubmission(req, res);
});

// Get a specific session
router.get("/sessions/:session_id", (req, res) => {
  guidanceController.getSession(req, res);
});

// Verify a session (lecturer only)
router.post("/sessions/:session_id/verify", (req, res) => {
  guidanceController.verifySession(req, res);
});

module.exports = router;
