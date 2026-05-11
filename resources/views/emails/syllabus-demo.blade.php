{{-- Unit IV: Mail Blade view rendered by SyllabusDemoMail. --}}
<h1>CXM Syllabus Demo Email</h1>
<p>Name: {{ $contactData['name'] }}</p>
<p>Email: {{ $contactData['email'] }}</p>
<p>Message: {{ $contactData['message'] }}</p>
@if(isset($contactData['attachment_path']))
    <p>Uploaded file path: {{ $contactData['attachment_path'] }}</p>
@endif
