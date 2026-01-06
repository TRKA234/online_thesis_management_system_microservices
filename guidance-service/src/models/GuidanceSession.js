const mongoose = require('mongoose');

const FileMetadataSchema = new mongoose.Schema({
  file_name: {
    type: String,
    required: true
  },
  s3_url: {
    type: String,
    required: true
  },
  file_size: {
    type: Number
  },
  mime_type: {
    type: String
  },
  uploaded_at: {
    type: Date,
    default: Date.now
  }
});

const MessageSchema = new mongoose.Schema({
  sender_id: {
    type: String,
    required: true
  },
  sender_name: {
    type: String,
    required: true
  },
  sender_role: {
    type: String,
    enum: ['Mahasiswa', 'Dosen', 'Kaprodi'],
    required: true
  },
  content: {
    type: String,
    required: true
  },
  files: [FileMetadataSchema],
  created_at: {
    type: Date,
    default: Date.now
  }
});

const GuidanceSessionSchema = new mongoose.Schema({
  submission_id: {
    type: String,
    required: true,
    index: true
  },
  student_id: {
    type: String,
    required: true,
    index: true
  },
  lecturer_id: {
    type: String,
    required: true,
    index: true
  },
  title: {
    type: String,
    default: 'Guidance Session'
  },
  messages: [MessageSchema],
  verified: {
    type: Boolean,
    default: false
  },
  verified_by: {
    type: String
  },
  verified_at: {
    type: Date
  },
  created_at: {
    type: Date,
    default: Date.now
  },
  updated_at: {
    type: Date,
    default: Date.now
  }
}, {
  timestamps: { createdAt: 'created_at', updatedAt: 'updated_at' }
});

// Indexes for better query performance
GuidanceSessionSchema.index({ submission_id: 1, created_at: -1 });
GuidanceSessionSchema.index({ student_id: 1, lecturer_id: 1 });

module.exports = mongoose.model('GuidanceSession', GuidanceSessionSchema);

