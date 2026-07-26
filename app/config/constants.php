<?php
/**
 * Application Constants and Enums
 */

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_LECTURER', 'lecturer');
define('ROLE_STUDENT', 'student');

// User Status
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_SUSPENDED', 'suspended');

// Course Status
define('COURSE_ACTIVE', 'active');
define('COURSE_INACTIVE', 'inactive');

// Student Status
define('STUDENT_ACTIVE', 'active');
define('STUDENT_INACTIVE', 'inactive');
define('STUDENT_GRADUATED', 'graduated');
define('STUDENT_SUSPENDED', 'suspended');

// Course Registration Status
define('REG_REGISTERED', 'registered');
define('REG_DROPPED', 'dropped');
define('REG_COMPLETED', 'completed');

// Fee Status
define('FEE_PENDING', 'pending');
define('FEE_PARTIAL', 'partial');
define('FEE_PAID', 'paid');
define('FEE_OVERDUE', 'overdue');

// Payment Status
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_CONFIRMED', 'confirmed');
define('PAYMENT_FAILED', 'failed');

// Assignment Status
define('ASSIGNMENT_DRAFT', 'draft');
define('ASSIGNMENT_PUBLISHED', 'published');
define('ASSIGNMENT_CLOSED', 'closed');

// Submission Status
define('SUBMISSION_SUBMITTED', 'submitted');
define('SUBMISSION_GRADED', 'graded');
define('SUBMISSION_LATE', 'late');

// Notification Types
define('NOTIF_ANNOUNCEMENT', 'announcement');
define('NOTIF_ALERT', 'alert');
define('NOTIF_REMINDER', 'reminder');
define('NOTIF_DEADLINE', 'deadline');
define('NOTIF_GRADE', 'grade');
define('NOTIF_ASSIGNMENT', 'assignment');
define('NOTIF_PAYMENT', 'payment');

// Assessment Types
define('ASSESS_QUIZ', 'quiz');
define('ASSESS_MID_SEMESTER', 'mid_semester');
define('ASSESS_FINAL_EXAM', 'final_exam');
define('ASSESS_ASSIGNMENT', 'assignment');
define('ASSESS_PROJECT', 'project');

// Default values
define('COURSES_PER_SEMESTER', 5);
define('MAX_CREDITS_PER_SEMESTER', 18);
define('DEFAULT_CGPA', 0.00);
define('PASSING_GRADE_POINT', 1.0);
define('ACADEMIC_YEAR', '2026/2027');

// File types
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']);
define('ALLOWED_CODE_TYPES', ['txt', 'py', 'java', 'cpp', 'js', 'php']);

// Payment methods
define('PAY_BANK_TRANSFER', 'bank_transfer');
define('PAY_CASH', 'cash');
define('PAY_CHECK', 'check');
define('PAY_ONLINE', 'online');

// HTTP Status codes
define('HTTP_OK', 200);
define('HTTP_CREATED', 201);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);
define('HTTP_NOT_FOUND', 404);
define('HTTP_CONFLICT', 409);
define('HTTP_UNPROCESSABLE', 422);
define('HTTP_SERVER_ERROR', 500);
