@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">About Me</h1>
    <p class="mb-4">
        I'm <strong>Nur'Azim Zahurin</strong>, a Senior Software Engineer based in Shah Alam, Selangor.  
        My career is rooted in the <strong>FinTech industry</strong>, where I've worked extensively on payment 
        gateways, e-wallets, and large-scale backend systems.  
        I thrive in solving complex technical challenges, improving system performance, 
        and mentoring developers to grow their skills.
    </p>

    <h2 class="text-xl font-semibold mb-2">Experience</h2>
    <div class="mb-4">
        <h3 class="font-semibold">Fiuu (Formerly Razer Merchant Services) — Senior Software Engineer (2023 - Present)</h3>
        <p>Lead development of payment gateway onboarding APIs, improved system scalability, 
        and mentored juniors while supporting daily operations.</p>
    </div>
    <div class="mb-4">
        <h3 class="font-semibold">Fiuu — Software Engineer (2020 - 2023)</h3>
        <p>Developed backend services and payment channel integrations using PHP, Laravel and Lumen.</p>
    </div>
    <div class="mb-4">
        <h3 class="font-semibold">Odekan Tech — Freelance Software Engineer (2020)</h3>
        <p>Built PUSPAL's event management system and Ollaweb marketplace using Laravel + Vue.js with payment integration.</p>
    </div>
    <div class="mb-4">
        <h3 class="font-semibold">Raudhah Pay — Junior Software Developer (2020)</h3>
        <p>Worked on Raudhah Prepaid e-wallet app, microservices APIs, and mall rewards system. 
        Acted as interim team lead for agile daily SCRUM.</p>
    </div>
    <div class="mb-6">
        <h3 class="font-semibold">Raudhah Pay — Intern Software Developer (2019 - 2020)</h3>
        <p>Contributed to school billing system and Raudhah Prepaid mobile app. Improved API documentation.</p>
    </div>

    <h2 class="text-xl font-semibold mb-2">Skills</h2>
    <ul class="list-disc list-inside mb-6">
        <li>Backend: PHP, Laravel, Lumen, Yii2</li>
        <li>Frontend: JavaScript, jQuery, Vue.js, Tailwind CSS, Bootstrap</li>
        <li>Databases: MySQL, MongoDB, CouchDB</li>
        <li>Tools: Docker, Git, Graylog, AWS SSM, AWS Cloudwatch, AWS S3, Aliyun OSS</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">Education</h2>
    <ul class="list-disc list-inside mb-6">
        <li><strong>Bachelor of Software Engineering</strong>, Universiti Teknikal Malaysia Melaka (UTeM), 2017 - 2020</li>
        <li><strong>Foundation in Computer Science</strong>, Negeri Sembilan Matriculation College, 2015 - 2016</li>
    </ul>

    <h2 class="text-xl font-semibold mb-2">Contact</h2>
    <ul class="list-none space-y-1">
        <li><strong>Email:</strong> <a href="mailto:nurazimzahurin@gmail.com" class="text-blue-600 underline">nurazimzahurin@gmail.com</a></li>
        <li><strong>Linkedin:</strong> <a href="https://www.linkedin.com/in/nur-azim-zahurin-41ab34218" target="_blank" class="text-blue-600 underline">www.linkedin.com/in/nur-azim-zahurin-41ab34218</a></li>
        <li><strong>GitHub:</strong> <a href="https://github.com/nurazimzahurin" target="_blank" class="text-blue-600 underline">github.com/nurazimzahurin</a></li>
    </ul>
</div>
@endsection
