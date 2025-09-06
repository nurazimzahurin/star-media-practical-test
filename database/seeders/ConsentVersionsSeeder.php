<?php

namespace Database\Seeders;

use App\Models\ConsentVersion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConsentVersionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ConsentVersion::insert([
            [
                'version' => 1,
                'scope' => 'terms',
                'title' => 'Terms of Service',
                'content' => '
                <p>Welcome to Web. By accessing or using our website <a href="https://web.com">web.com</a> (the "Site"), you agree to be bound by these Terms & Conditions. If you do not agree, please discontinue use of the Site.</p>

                <h2>1. Use of the Site</h2>
                <ul>
                    <li>You agree to use the Site only for lawful purposes.</li>
                    <li>You may not use the Site in any way that could damage, disable, or impair our services.</li>
                    <li>You are responsible for ensuring that your access and use of the Site complies with all applicable laws and regulations.</li>
                </ul>

                <h2>2. Intellectual Property</h2>
                <p>All content, trademarks, logos, and materials on the Site are the property of Web or its licensors and are protected by intellectual property laws. You may not reproduce, distribute, or create derivative works without prior written permission.</p>

                <h2>3. User Content</h2>
                <p>By submitting content to the Site, you grant Web a non-exclusive, royalty-free, worldwide license to use, reproduce, modify, and display such content for the purpose of operating the Site.</p>
                <p>You are solely responsible for the content you provide and must ensure it does not violate any laws or third-party rights.</p>

                <h2>4. Disclaimers</h2>
                <p>The Site is provided on an "as is" and "as available" basis. We make no warranties, express or implied, regarding the accuracy, reliability, or availability of the Site.</p>

                <h2>5. Limitation of Liability</h2>
                <p>To the maximum extent permitted by law, Web shall not be liable for any damages arising from your use of the Site, including but not limited to indirect, incidental, or consequential damages.</p>

                <h2>6. Third-Party Links</h2>
                <p>The Site may contain links to third-party websites. We are not responsible for the content, policies, or practices of such sites.</p>

                <h2>7. Termination</h2>
                <p>We reserve the right to suspend or terminate your access to the Site at our discretion, without prior notice, if you violate these Terms & Conditions.</p>

                <h2>8. Changes to Terms</h2>
                <p>We may update these Terms & Conditions from time to time. Changes will be effective immediately upon posting on this page. Continued use of the Site constitutes acceptance of the updated terms.</p>

                <h2>9. Governing Law</h2>
                <p>These Terms & Conditions shall be governed by and construed under the laws of your jurisdiction, without regard to conflict of law principles.</p>

                <h2>10. Contact Us</h2>
                <p>If you have any questions about these Terms & Conditions, please contact us at:</p>
                <p><strong>Web</strong><br>
                Email: <a href="mailto:nurazimzahurin@gmail.com">nurazimzahurin@gmail.com</a><br>
                Website: <a href="https://web.com">web.com</a></p>
                ',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'version' => 1,
                'scope' => 'privacy',
                'title' => 'Privacy Policy',
                'content' => '
                <p>Web ("we," "our," or "us") values your privacy. This Privacy Policy explains how we collect, use, disclose, and protect your information when you visit our website <a href="https://web.com">web.com</a> (the "Site").</p>
                <p>By accessing or using the Site, you agree to the terms of this Privacy Policy. If you do not agree, please discontinue use of the Site.</p>

                <h2>1. Information We Collect</h2>
                <p>We may collect the following types of information:</p>
                <ul>
                    <li><strong>Personal Information:</strong> Name, email address, phone number, or other details you provide when you register, contact us, or submit forms.</li>
                    <li><strong>Non-Personal Information:</strong> Browser type, device information, operating system, IP address, and general usage data collected automatically through cookies, analytics tools, and server logs.</li>
                    <li><strong>User-Generated Content:</strong> Any data, files, or content you choose to upload or share through the Site.</li>
                </ul>

                <h2>2. How We Use Your Information</h2>
                <p>We use collected information for purposes including:</p>
                <ul>
                    <li>To provide, maintain, and improve our Site and services.</li>
                    <li>To personalize user experience and deliver relevant content.</li>
                    <li>To respond to inquiries, feedback, or support requests.</li>
                    <li>To send important updates, notifications, or marketing (with your consent).</li>
                    <li>To protect against fraud, unauthorized activity, or misuse of our services.</li>
                </ul>

                <h2>3. Cookies and Tracking Technologies</h2>
                <p>We use cookies and similar technologies to:</p>
                <ul>
                    <li>Analyze site traffic and performance.</li>
                    <li>Remember preferences and enhance user experience.</li>
                    <li>Provide relevant ads (if applicable).</li>
                </ul>
                <p>You may disable cookies in your browser settings, but some parts of the Site may not function properly.</p>

                <h2>4. How We Share Your Information</h2>
                <p>We do <strong>not sell</strong> your personal information. We may share information only in the following cases:</p>
                <ul>
                    <li>With trusted service providers (e.g., hosting, analytics, payment processors) under confidentiality agreements.</li>
                    <li>To comply with legal obligations, enforce our terms, or protect rights, safety, and property.</li>
                    <li>In case of business transfer, merger, or acquisition.</li>
                </ul>

                <h2>5. Data Security</h2>
                <p>We take reasonable technical and organizational measures to protect your information from unauthorized access, disclosure, or loss. However, no method of transmission or storage is 100% secure, and we cannot guarantee absolute security.</p>

                <h2>6. Your Rights</h2>
                <p>Depending on your location, you may have the right to:</p>
                <ul>
                    <li>Access, correct, or delete your personal data.</li>
                    <li>Restrict or object to certain processing.</li>
                    <li>Withdraw consent at any time.</li>
                    <li>Request data portability.</li>
                </ul>
                <p>To exercise these rights, contact us at <a href="mailto:nurazimzahurin@gmail.com">nurazimzahurin@gmail.com</a>.</p>

                <h2>7. Third-Party Links</h2>
                <p>Our Site may contain links to third-party websites. We are not responsible for the privacy practices or content of such external sites.</p>

                <h2>8. Children\'s Privacy</h2>
                <p>Our Site is <strong>not intended for children under 13</strong> (or the minimum age in your jurisdiction). We do not knowingly collect personal information from children. If we become aware of such collection, we will delete it immediately.</p>

                <h2>9. Changes to This Policy</h2>
                <p>We may update this Privacy Policy from time to time. Changes will be effective upon posting on this page with a new "Effective Date." We encourage you to review this page periodically.</p>

                <h2>10. Contact Us</h2>
                <p>If you have any questions about this Privacy Policy, please contact us at:</p>
                <p><strong>Web</strong><br>
                Email: <a href="mailto:nurazimzahurin@gmail.com">nurazimzahurin@gmail.com</a><br>
                Website: <a href="https://web.com">web.com</a></p>
                ',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
