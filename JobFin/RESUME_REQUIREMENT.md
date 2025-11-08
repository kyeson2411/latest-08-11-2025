# Resume Requirement for Job Applications

## 📄 Overview

Applicants **must have a resume** to submit job applications. This ensures employers receive complete applications with all necessary candidate information.

---

## ✅ Implementation Details

### **1. Backend Validation** (`applicant/apply-job.php`)

**Resume Validation Logic:**
```php
// Validate that a resume is provided
if (empty($resume_path)) {
    $error = 'Resume is required. Please upload a resume or use your profile resume.';
}
```

**Two Ways to Provide Resume:**
1. **Use Profile Resume** - If applicant has uploaded resume to profile
2. **Upload New Resume** - Upload a different resume for this specific application

**Accepted Formats:**
- PDF (.pdf)
- Microsoft Word (.doc, .docx)
- Max file size: 5MB

---

### **2. Frontend UI Improvements**

#### **A. Apply Job Page** (`applicant/apply-job.php`)

**With Profile Resume:**
- ✅ Shows checkbox: "Use my profile resume"
- ✅ Option to upload different resume
- ✅ Clear "(Required)" label

**Without Profile Resume:**
- ⚠️ **Red warning box** with exclamation icon
- ⚠️ Message: "You must upload a resume to apply for this job"
- ⚠️ Link to add resume to profile
- ⚠️ Required file upload field (HTML5 required attribute)
- ⚠️ Red-themed upload area to draw attention

#### **B. Job View Page** (`applicant/view-job.php`)

**Warning Before Applying:**
- Shows amber/yellow warning box if no profile resume
- Message: "Resume Required - You need to upload a resume to apply"
- Link to profile page to add resume
- Appears above "Apply Now" button

---

## 🎯 User Flow

### **Scenario 1: Applicant Has Profile Resume**
```
View Job → Click "Apply Now" → See application form →
✅ "Use my profile resume" checked by default →
Fill cover letter → Submit → Success!
```

### **Scenario 2: Applicant Has No Resume**
```
View Job → See warning "Resume Required" →
Option A: Click "Apply Now" → See red warning →
         Upload resume → Fill cover letter → Submit → Success!

Option B: Click profile link → Add resume to profile →
         Return to job → Click "Apply Now" →
         Use profile resume → Submit → Success!
```

### **Scenario 3: Try to Submit Without Resume**
```
Apply without resume → Backend validation fails →
Error message: "Resume is required. Please upload a resume
or use your profile resume."
```

---

## 🔒 Security & Validation

### **Backend Protection:**
- ✅ Validates resume exists before database insertion
- ✅ Checks file upload errors
- ✅ Validates file types (PDF, DOC, DOCX only)
- ✅ Cannot bypass with empty submissions

### **Frontend Validation:**
- ✅ HTML5 `required` attribute when no profile resume
- ✅ Clear visual warnings
- ✅ Helpful error messages
- ✅ Links to add resume to profile

---

## 🎨 Visual Indicators

### **Colors & Icons:**
- 🟢 **Green/Indigo** - Profile resume available (default state)
- 🔴 **Red** - No resume, must upload (alert state)
- 🟡 **Amber** - Warning/informational (on job view page)

### **Icons:**
- ⚠️ `fa-exclamation-triangle` - Warning/required
- 📄 `fa-file-pdf` - Resume/document
- ☁️ `fa-cloud-upload-alt` - Upload action

---

## 📊 Benefits

### **For Employers:**
- ✅ All applications include resumes
- ✅ Complete candidate information
- ✅ Better quality applications
- ✅ Easier candidate evaluation

### **For Applicants:**
- ✅ Clear requirements before applying
- ✅ Option to use saved resume (convenience)
- ✅ Can upload custom resume per job
- ✅ Helpful guidance throughout process

---

## 🔧 Technical Implementation

### **Files Modified:**

1. **`applicant/apply-job.php`**
   - Added resume validation (line 55-58)
   - Enhanced resume upload UI with warnings
   - Added conditional styling based on profile resume status

2. **`applicant/view-job.php`**
   - Added warning box before Apply button (line 124-135)
   - Informs users about resume requirement upfront

### **Database:**
- `applications.resume_path` - Stores path to uploaded resume
- Can be from profile or application-specific upload

---

## 💡 Additional Features

### **Smart Defaults:**
- Profile resume is **pre-selected** by default (if exists)
- Reduces clicks for returning applicants
- Encourages profile completion

### **Flexibility:**
- Can use different resume for different jobs
- Useful for tailored applications
- Optional upload even with profile resume

### **User Guidance:**
- Links to profile page from warnings
- Clear instructions at each step
- Professional, helpful tone

---

## ✅ Testing Checklist

Test these scenarios:

- [ ] Apply with profile resume ✅
- [ ] Apply with newly uploaded resume ✅
- [ ] Try to submit without resume (should fail) ✅
- [ ] Apply without profile resume (must upload) ✅
- [ ] Upload invalid file type (should reject) ✅
- [ ] See warning on job view page (no profile resume) ✅
- [ ] Upload resume too large (should reject based on PHP settings) ✅

---

## 🎉 Result

**Professional Application Process:**
- Every application includes a resume
- Clear requirements communicated upfront
- User-friendly with helpful guidance
- Flexible for different use cases
- Secure backend validation

Employers can now be confident that all applications include complete candidate information, including resumes! 📄✨
