







//*Ref: "users"."id" < "bookings"."patient_id"
//*Ref: "users"."id" < "doctors"."user_id"
//*Ref: "users"."id" < "reviews"."patient_id"
//*Ref: "users"."id" < "favorites"."patient_id"
//*Ref: "users"."id" < "conversations"."patient_id"
//*Ref: "users"."id" < "search_histories"."patient_id"
//*Ref: "users"."id" < "messages"."sender_user_id"
//*Ref: "users"."id" < "notification_logs"."user_id"
//*Ref: "users"."id" < "otp_codes"."user_id"
//*Ref: "users"."id" < "audit_logs"."actor_user_id"

//&Ref: "bookings"."id" < "payments"."booking_id"
//&Ref: "bookings"."id" < "reviews"."booking_id"

//^Ref: "doctors"."id" < "doctor_time_slots"."doctor_id"
//^Ref: "doctors"."id" < "bookings"."doctor_id"
//^Ref: "doctors"."id" < "favorites"."doctor_id"
//^Ref: "doctors"."id" < "reviews"."doctor_id"
//^Ref: "doctors"."id" < "conversations"."doctor_id"
//^Ref: "doctors"."id" < "cancellation_policies"."doctor_id"


//*Ref: "conversations"."id" < "messages"."conversation_id"
//*Ref: "doctor_time_slots"."id" < "bookings"."time_slot_id"









//~ Users  =>   ['admin', 'patient' , 'doctor']
//~        => admin => add new patient
//~        => admin => 

//~        => patient => booking
//~        => patient => payment
//~        =>
//~        =>





<!--
//* 1. جدول المستخدمين (Users Table)  هذا الجدول هو الأساس، وبدلاً من إنشاء جداول منفصلة لكل نوع، نستخدم حقل Role للتمييز بينهم.
//& User_ID (مفتاح أساسي)
//& Full_Name
//& Email / Password
//& Phone_Number
//& Role: (Patient, Doctor, Admin)
//& Profile_Picture


//* جدول الأطباء (Doctors Table)                                         يحتوي على التفاصيل المهنية للطبيب (يرتبط بجدول المستخدمين).
//& Doctor_ID (مفتاح أساسي)
//& User_ID (مفتاح أجنبي)
//& Specialization: (التخصص)
//& Bio: (نبذة عن الطبيب)
//& Consultation_Fee: (سعر الكشف)
//& Clinic_Address: (عنوان العيادة)

//* جدول المواعيد المتاحة (Schedules Table)                               هنا يحدد الطبيب الأوقات التي يكون فيها متاحاً لاستقبال المرضى.
//& Schedule_ID
//& Doctor_ID
//& Day_of_Week: (السبت، الأحد، إلخ)
//& Start_Time / End_Time                    ********
//& Slot_Duration: (مدة الكشف، مثلاً 30 دقيقة)  *******

//* جدول الحجوزات (Appointments Table)                                                     يربط بين المريض والطبيب والوقت المحدد.
//&? Appointment_ID
//& Patient_ID (User_ID الخاص بالمريض)
//& Doctor_ID
//&? Appointment_Date
//&? Status: (Pending, Confirmed, Cancelled, Completed)

//* جدول المحادثات (Chat/Messages Table)                                                        لتخزين الرسائل بين الطبيب والمريض.
//& Message_ID
//& Sender_ID
//& Receiver_ID
//& Message_Text
//& Timestamp: (وقت الإرسال)

//* جدول المدفوعات (Payments Table)                                                              لتتبع عمليات الدفع داخل التطبيق.
//& Payment_ID
//& Appointment_ID
//& Amount
//& Payment_Status: (Paid, Refunded, Failed)
//& Transaction_ID: (رقم العملية من بوابة الدفع)

//* جدول التقييمات (Reviews Table)                                                                     نظام المراجعة الذي ذكرته.
//& Review_ID
//& Patient_ID
//& Doctor_ID
//& Rating: (من 1 إلى 5)
//& Comment: (رأي المريض) -->





1. هيكلية جدول الـ OTP (Proposed Schema)يفضل تسمية الجدول otp_verifications ويتكون من الحقول التالية:اسم الحقل (Field)النوع (Type)الوصفidInteger (PK)المعرف الفريد للسجل.user_idInteger (FK)يربط الرمز بالمستخدم (Patient أو Doctor).otp_codeString/Intالرمز المرسل (مثلاً: 5509). يفضل تشفيره أحياناً.typeEnumنوع العملية (Login, Reset_Password, Confirm_Booking).identifierString(اختياري) رقم الهاتف أو الإيميل الذي أُرسل إليه الرمز.expires_atDateTimeوقت انتهاء الصلاحية (بعد 5 أو 10 دقائق مثلاً).is_usedBooleanالقيمة الافتراضية false وتصبح true عند الاستخدام بنجاح.created_atDateTimeوقت إنشاء الرمز.



//* User & Doctor	         علاقة (1:1) كل طبيب هو مستخدم بالأساس.
//* Doctor & Appointments	علاقة (1:N) الطبيب الواحد لديه مواعيد كثيرة.
//* Patient & Appointments	علاقة (1:N) المريض الواحد يمكنه حجز مواعيد كثيرة.
//* Appointment & Payment	علاقة (1:1) كل حجز له عملية دفع واحدة.


//* users   ->   hasOne  -> profile       => 
//* profile ->   hasOne  -> users         => 


//* 
//* 
//* 
//* 
//* 
//* 
//* 
//* 
