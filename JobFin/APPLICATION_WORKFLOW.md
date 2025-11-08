# Application Status Workflow

## 📋 Professional Application Management System

This system follows industry-standard practices (similar to SEEK, LinkedIn, etc.) for managing job applications.

---

## 🔄 Status Workflow

```
┌──────────┐
│ PENDING  │ ─┐
└──────────┘  │
              │
              ├──► REVIEWED ──┐
              │               │
              ├──► SHORTLISTED├──► INTERVIEW ──┬──► ACCEPTED ✅ (FINAL)
              │               │                 │
              └───────────────┴─────────────────┴──► REJECTED ❌ (FINAL)
```

---

## ✅ Valid Status Transitions

### **Pending** (New Application)
Can transition to:
- ✅ **Reviewed** - Employer has reviewed the application
- ✅ **Shortlisted** - Candidate meets requirements
- ✅ **Interview** - Skip straight to interview
- ✅ **Rejected** - Not a good fit

### **Reviewed** (Application Reviewed)
Can transition to:
- ✅ **Shortlisted** - Candidate is promising
- ✅ **Interview** - Invite for interview
- ✅ **Rejected** - Not moving forward

### **Shortlisted** (Candidate on Short List)
Can transition to:
- ✅ **Interview** - Ready to interview
- ✅ **Rejected** - Changed decision

### **Interview** (Interview Scheduled/Completed)
Can transition to:
- ✅ **Accepted** - Offer extended ✅
- ✅ **Rejected** - Not selected ❌

### **Accepted** (Offer Extended) ✅
- 🔒 **FINAL STATE** - No further changes allowed
- Candidate has been hired for the position

### **Rejected** (Application Declined) ❌
- 🔒 **FINAL STATE** - No further changes allowed
- Application process complete

---

## 🚫 What's NOT Allowed

❌ **Cannot reject an accepted candidate**
- Once accepted, the status is locked
- Prevents accidental or malicious status changes

❌ **Cannot change status of rejected applications**
- Rejected is a final decision
- Maintains data integrity

❌ **Cannot skip backward in the workflow**
- Example: Cannot go from Interview back to Pending
- Ensures logical progression

---

## 🔐 Backend Protection

The system has **two layers of protection**:

### 1. **Frontend UI** (employer/applications.php)
- Hides inappropriate action buttons
- Shows only valid next steps
- Displays lock icon for final states

### 2. **Backend API** (api/update-application-status.php)
- Validates all status transitions
- Prevents API abuse/bypass attempts
- Returns clear error messages for invalid transitions

Example error responses:
```json
{
    "success": false,
    "message": "Cannot change status of accepted applications. This is a final state."
}

{
    "success": false,
    "message": "Invalid status transition from 'interview' to 'pending'"
}
```

---

## 🎨 UI Improvements

### **Status Badges**
- 🟡 **Pending** - Yellow
- 🔵 **Reviewed** - Blue
- 🟣 **Shortlisted** - Indigo
- 🟣 **Interview** - Purple
- 🟢 **Accepted** - Green
- 🔴 **Rejected** - Red

### **Action Buttons**
Each status shows only relevant next actions:
- **Pending**: Review, Shortlist, Interview, Reject
- **Reviewed**: Shortlist, Interview, Reject
- **Shortlisted**: Interview, Reject
- **Interview**: Accept, Reject
- **Accepted/Rejected**: 🔒 Locked (no actions)

### **Filter Tabs**
View applications by status:
- All
- Pending
- Reviewed
- Shortlisted
- Interview
- Accepted
- Rejected *(newly added)*

---

## 📱 Applicant Notifications

When status changes, applicants receive:
1. **In-app notification** with company name
2. **Badge in navbar** showing unread count

Notification messages:
- **Reviewed**: "Your application has been reviewed by [Company]"
- **Shortlisted**: "You have been shortlisted for [Job] at [Company]"
- **Interview**: "You have been invited for an interview for [Job] at [Company]. Please wait for an email from [Company] for the details of your interview."
- **Accepted**: "Congratulations! Your application has been accepted for [Job] at [Company]"
- **Rejected**: "Your application for [Job] at [Company] was not successful"

---

## ✨ Key Benefits

✅ **Professional** - Matches industry standards (SEEK, LinkedIn, Indeed)
✅ **Logical** - Clear progression through hiring stages
✅ **Protected** - Final states cannot be changed
✅ **User-Friendly** - Shows only relevant actions
✅ **Transparent** - Applicants always know their status
✅ **Secure** - Backend validation prevents abuse

---

## 🎯 Summary

The application workflow now ensures:
- ✅ Accepted candidates cannot be rejected
- ✅ Rejected applications are final
- ✅ Only logical status transitions are allowed
- ✅ Both frontend and backend validation
- ✅ Clear visual indicators for all states
- ✅ Professional user experience

This creates a reliable, professional application management system that protects data integrity and provides a great user experience for both employers and applicants.
