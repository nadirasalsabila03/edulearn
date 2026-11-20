<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas11Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $materials = [
            [
                'title' => 'Application Letter',
                'content' => <<<'HTML'
<h2>1. Definition of Application Letter</h2>
<p>An application letter is a formal letter written by someone who wants to apply for a job or a particular position. It introduces the applicant, explains their qualifications, and shows their interest in a position offered by a company or organization.</p>
<p>An application letter is usually sent together with a curriculum vitae (CV) or resume. It gives the employer an overview of the applicant's educational background, skills, experience, and reasons for applying. A good application letter should be clear, professional, polite, and relevant to the job requirements.</p>

<h2>2. Social Function</h2>
<ul>
<li>To apply for a job or position.</li>
<li>To introduce the applicant to an employer.</li>
<li>To explain educational background and work experience.</li>
<li>To demonstrate the applicant's skills and qualifications.</li>
<li>To show the applicant's interest and motivation for a particular position.</li>
<li>To encourage the employer to consider the applicant for an interview.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Heading</td><td>Contains the applicant's address, date, and recipient's address.</td></tr>
<tr><td>Salutation</td><td>A formal greeting, such as Dear Hiring Manager.</td></tr>
<tr><td>Opening Paragraph</td><td>States the purpose of writing and the position being applied for. It may also explain where the applicant found the job advertisement.</td></tr>
<tr><td>Body Paragraph</td><td>Explains qualifications, education, skills, achievements, and relevant experience that make the applicant suitable for the position.</td></tr>
<tr><td>Closing Paragraph</td><td>Expresses appreciation and hopes for an interview opportunity. It may mention attached documents.</td></tr>
<tr><td>Signature</td><td>Contains a formal closing phrase and the applicant's name.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Formal language: uses polite and professional expressions.</li>
<li>Simple Present Tense: describes current abilities and qualifications.</li>
<li>Simple Past Tense: describes previous work or educational experiences.</li>
<li>Action verbs: managed, organized, developed, assisted, and coordinated.</li>
<li>Modal verbs: can, could, and would.</li>
<li>Personal pronouns: I and my are commonly used to explain the applicant's background.</li>
<li>Positive expressions: demonstrate confidence without exaggerating qualifications.</li>
</ul>

<h2>5. Useful Expressions</h2>
<table>
<thead><tr><th>Expression</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>I am writing to apply for...</td><td>Saya menulis untuk melamar...</td></tr>
<tr><td>I am interested in the position of...</td><td>Saya tertarik pada posisi...</td></tr>
<tr><td>I have experience in...</td><td>Saya memiliki pengalaman dalam...</td></tr>
<tr><td>I believe I am qualified for...</td><td>Saya yakin memenuhi kualifikasi untuk...</td></tr>
<tr><td>Thank you for your consideration.</td><td>Terima kasih atas pertimbangannya.</td></tr>
<tr><td>I look forward to hearing from you.</td><td>Saya menantikan kabar dari Anda.</td></tr>
</tbody>
</table>

<h2>6. Example of Application Letter</h2>
<div class="lesson-example">
<strong>Application for Administrative Staff</strong>
<p>Palembang, 8 November 2026</p>
<p>Dear Hiring Manager,</p>
<p>I am writing to apply for the Administrative Staff position at your company. I learned about this opportunity through your company's website.</p>
<p>I graduated from senior high school and have good computer skills. I am able to use word processing and spreadsheet applications. I am also responsible, organized, and willing to learn new things.</p>
<p>During my school activities, I often helped organize documents and prepare reports. These experiences helped me develop communication, teamwork, and time management skills.</p>
<p>I believe my skills and motivation would make me a suitable candidate for this position. I have attached my curriculum vitae for your consideration.</p>
<p>Thank you for your time and consideration. I look forward to the opportunity to discuss my application in an interview.</p>
<p>Sincerely,<br>Andi Pratama</p>
</div>

<h2>7. Tips for Writing an Application Letter</h2>
<ol>
<li>Read the job requirements carefully before writing the letter.</li>
<li>Use a clear and professional format.</li>
<li>Address the letter to the correct person or hiring department when possible.</li>
<li>Explain relevant qualifications and skills that match the position.</li>
<li>Use polite and formal language throughout the letter.</li>
<li>Avoid unnecessary personal information and unsupported claims.</li>
<li>Check grammar, spelling, and punctuation.</li>
<li>Make sure all required documents are attached before sending the application.</li>
</ol>

<h2>8. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the purpose of an application letter?</p>
<p><strong>Answer:</strong> To apply for a job and introduce the applicant's qualifications to an employer.</p>
<strong>Question 2:</strong>
<p>Which expression is suitable for a formal application letter?</p>
<p><strong>Answer:</strong> "I am writing to apply for the position of..."</p>
<strong>Question 3:</strong>
<p>What information is usually included in the body paragraph?</p>
<p><strong>Answer:</strong> Education, skills, qualifications, and work experience.</p>
<strong>Question 4:</strong>
<p>Why should an application letter use formal language?</p>
<p><strong>Answer:</strong> Because it is a professional document sent to an employer or organization.</p>
</div>

<h2>9. Summary</h2>
<ul>
<li>An application letter is a formal letter used to apply for a job or position.</li>
<li>Its purpose is to introduce the applicant and explain their qualifications to an employer.</li>
<li>Its structure includes heading, salutation, opening paragraph, body paragraph, closing paragraph, and signature.</li>
<li>The body paragraph explains education, skills, achievements, and relevant experience.</li>
<li>It commonly uses formal language, Simple Present Tense, Simple Past Tense, and action verbs.</li>
<li>A good application letter should be professional, clear, polite, and relevant to the position.</li>
</ul>
HTML
            ],
            [
                'title' => 'Personal Letter',
                'content' => <<<'HTML'
<h2>1. Definition of Personal Letter</h2>
<p>A personal letter is an informal letter written to communicate with friends, family members, or people we know personally. It is commonly used to share experiences, express feelings, give news, and maintain relationships.</p>
<p>Unlike formal letters, personal letters usually use friendly and relaxed language. The writer can share daily activities, personal stories, invitations, congratulations, apologies, or other information. Personal letters may be written by hand or sent through digital communication.</p>

<h2>2. Social Function</h2>
<ul>
<li>To share personal experiences and information.</li>
<li>To express feelings and emotions.</li>
<li>To congratulate or thank someone.</li>
<li>To maintain relationships with friends and family.</li>
<li>To invite someone to an event.</li>
<li>To share news and personal activities with people we know.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Place and Date</td><td>Shows where and when the letter was written.</td></tr>
<tr><td>Salutation</td><td>Contains an informal greeting, such as Dear Rina or Hi, Sarah.</td></tr>
<tr><td>Opening</td><td>Begins the conversation and may ask about the recipient's condition.</td></tr>
<tr><td>Body</td><td>Contains the main message, personal experiences, news, or information.</td></tr>
<tr><td>Closing</td><td>Ends the message with a friendly expression or a wish.</td></tr>
<tr><td>Signature</td><td>Contains the sender's name.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Informal expressions: Hi, Hello, How are you?</li>
<li>Personal pronouns: I, you, we, and my.</li>
<li>Simple Present Tense: describes current situations and daily activities.</li>
<li>Simple Past Tense: tells past experiences or events.</li>
<li>Contractions: I'm, don't, can't, and we're.</li>
<li>Expressions of feelings: happy, excited, sorry, and grateful.</li>
<li>Friendly vocabulary: uses words and expressions suitable for personal relationships.</li>
</ul>

<h2>5. Common Expressions</h2>
<table>
<thead><tr><th>English Expression</th><th>Indonesian Meaning</th></tr></thead>
<tbody>
<tr><td>How are you?</td><td>Apa kabarmu?</td></tr>
<tr><td>I hope you are doing well.</td><td>Semoga kamu baik-baik saja.</td></tr>
<tr><td>It was nice to hear from you.</td><td>Senang mendengar kabar darimu.</td></tr>
<tr><td>Take care!</td><td>Jaga dirimu!</td></tr>
<tr><td>See you soon.</td><td>Sampai bertemu lagi.</td></tr>
<tr><td>Best wishes.</td><td>Salam terbaik.</td></tr>
</tbody>
</table>

<h2>6. Example of Personal Letter</h2>
<div class="lesson-example">
<strong>A Letter to My Friend</strong>
<p>Palembang, 8 November 2026</p>
<p>Dear Rina,</p>
<p>How are you? I hope you are doing well. I am writing this letter to tell you about my new school activities.</p>
<p>Last week, I joined a school event with my classmates. We participated in several activities, played games, and met new friends. It was a wonderful experience because everyone worked together and enjoyed the event.</p>
<p>Besides that, I have been busy with my school assignments. I am trying to manage my time so I can study and still have time to relax.</p>
<p>I really miss spending time with you. I hope we can meet again during the next holiday. Please tell me about your activities too.</p>
<p>Take care and write back soon!</p>
<p>Your friend,<br>Nadia</p>
</div>

<h2>7. Differences Between Personal and Formal Letters</h2>
<table>
<thead><tr><th>Personal Letter</th><th>Formal Letter</th></tr></thead>
<tbody>
<tr><td>Uses informal language.</td><td>Uses formal language.</td></tr>
<tr><td>Written to friends or family.</td><td>Written to institutions or organizations.</td></tr>
<tr><td>Has a flexible structure.</td><td>Usually follows a formal structure.</td></tr>
<tr><td>Can contain personal feelings and experiences.</td><td>Focuses on official purposes and information.</td></tr>
<tr><td>Uses friendly greetings and closings.</td><td>Uses professional greetings and closings.</td></tr>
</tbody>
</table>

<h2>8. Tips for Writing a Personal Letter</h2>
<ol>
<li>Determine who will receive the letter.</li>
<li>Use a friendly greeting that matches your relationship with the recipient.</li>
<li>Write the main message clearly and naturally.</li>
<li>Share relevant experiences, feelings, or information.</li>
<li>Use expressions that match your relationship with the recipient.</li>
<li>End the letter with a friendly closing.</li>
<li>Check spelling and sentence clarity before sending the letter.</li>
</ol>

<h2>9. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>Who usually receives a personal letter?</p>
<p><strong>Answer:</strong> Friends, family members, or people we know personally.</p>
<strong>Question 2:</strong>
<p>Is informal language appropriate for a personal letter?</p>
<p><strong>Answer:</strong> Yes, because personal letters are generally used for informal communication.</p>
<strong>Question 3:</strong>
<p>What does "I hope you are doing well" mean?</p>
<p><strong>Answer:</strong> Semoga kamu baik-baik saja.</p>
<strong>Question 4:</strong>
<p>What is the function of the body section?</p>
<p><strong>Answer:</strong> To deliver the main message or personal information.</p>
</div>

<h2>10. Summary</h2>
<ul>
<li>A personal letter is an informal written message used to communicate with people personally.</li>
<li>Its purpose is to share experiences, feelings, news, and information.</li>
<li>Its structure includes place and date, salutation, opening, body, closing, and signature.</li>
<li>It commonly uses informal expressions, personal pronouns, and contractions.</li>
<li>Personal letters use friendly language, while formal letters use professional language.</li>
<li>A good personal letter communicates its message clearly and maintains a friendly tone.</li>
</ul>
HTML
            ],
            [
                'title' => 'Analytical Exposition Text',
                'content' => <<<'HTML'
<h2>1. Definition of Analytical Exposition</h2>
<p>Analytical exposition is a type of text that presents the writer's opinion about an issue and supports it with arguments and evidence. The writer explains why a particular idea or point of view is important, reasonable, or worth considering.</p>
<p>This text commonly discusses topics related to education, technology, health, the environment, and social issues. The arguments should be arranged logically so readers can understand the writer's position and the reasons behind it.</p>

<h2>2. Social Function</h2>
<ul>
<li>To persuade readers to accept a particular point of view.</li>
<li>To present arguments about an issue.</li>
<li>To encourage critical thinking.</li>
<li>To explain why an issue deserves attention.</li>
<li>To support an opinion using logical reasons and relevant information.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Thesis</td><td>Introduces the topic and presents the writer's position or opinion about the issue.</td></tr>
<tr><td>Arguments</td><td>Provides reasons, explanations, facts, and evidence supporting the thesis. Each argument strengthens the writer's position.</td></tr>
<tr><td>Reiteration</td><td>Restates the writer's position and summarizes the main arguments presented in the text.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Simple Present Tense: discusses general facts and opinions.</li>
<li>Connectives: firstly, secondly, furthermore, moreover, and therefore.</li>
<li>Modal verbs: should, must, can, and need to.</li>
<li>Abstract nouns: education, environment, technology, and health.</li>
<li>Evaluative words: important, beneficial, necessary, effective, and harmful.</li>
<li>Cause-and-effect expressions: because, since, consequently, and as a result.</li>
<li>Logical arguments: statements supported by reasons, examples, or relevant information.</li>
</ul>

<h2>5. Useful Expressions</h2>
<table>
<thead><tr><th>Expression</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>In my opinion</td><td>Menurut pendapat saya</td></tr>
<tr><td>Firstly</td><td>Pertama</td></tr>
<tr><td>Furthermore</td><td>Selain itu</td></tr>
<tr><td>For this reason</td><td>Karena alasan ini</td></tr>
<tr><td>Therefore</td><td>Oleh karena itu</td></tr>
<tr><td>In conclusion</td><td>Kesimpulannya</td></tr>
</tbody>
</table>

<h2>6. Example of Analytical Exposition</h2>
<div class="lesson-example">
<strong>Title: The Importance of Reading Books</strong>
<h3>Thesis</h3>
<p>Reading books is an important activity for students because it provides knowledge and improves learning skills. Books contain information about many subjects and can help students understand topics beyond what they learn in the classroom.</p>
<h3>Arguments</h3>
<p>Firstly, reading helps students learn new information and understand different subjects. Books provide explanations that can support classroom learning and help students develop a deeper understanding of a topic.</p>
<p>Secondly, reading improves vocabulary and language skills. Students who read regularly become more familiar with new words, sentence structures, and expressions. This can help them communicate more effectively in speaking and writing.</p>
<p>Furthermore, reading can develop critical thinking because students learn to analyze information, compare ideas, and understand different points of view. These abilities are useful when students need to solve problems or make decisions.</p>
<h3>Reiteration</h3>
<p>In conclusion, reading books provides many benefits for students. It increases knowledge, improves language skills, and develops critical thinking. Therefore, students should develop a regular reading habit.</p>
</div>

<h2>7. Analytical Exposition vs Hortatory Exposition</h2>
<table>
<thead><tr><th>Analytical Exposition</th><th>Hortatory Exposition</th></tr></thead>
<tbody>
<tr><td>Thesis, arguments, reiteration.</td><td>Thesis, arguments, recommendation.</td></tr>
<tr><td>Emphasizes convincing readers about an opinion.</td><td>Emphasizes persuading readers to take action.</td></tr>
<tr><td>Usually restates the writer's position.</td><td>Usually gives a recommendation or suggestion.</td></tr>
<tr><td>Focuses on why an opinion is reasonable.</td><td>Focuses on what readers should do about an issue.</td></tr>
</tbody>
</table>

<h2>8. Steps to Write Analytical Exposition</h2>
<ol>
<li>Choose an issue or topic that can be discussed through arguments.</li>
<li>Decide your position or opinion about the issue.</li>
<li>Collect relevant facts, examples, and supporting information.</li>
<li>Write a thesis statement that clearly introduces your position.</li>
<li>Develop arguments in a logical order.</li>
<li>Use evidence and examples to strengthen each argument.</li>
<li>Write a reiteration to restate and strengthen your position.</li>
<li>Check grammar, spelling, and organization.</li>
</ol>

<h2>9. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the main purpose of analytical exposition?</p>
<p><strong>Answer:</strong> To persuade readers to accept the writer's point of view through arguments.</p>
<strong>Question 2:</strong>
<p>What are the three main parts of analytical exposition?</p>
<p><strong>Answer:</strong> Thesis, arguments, and reiteration.</p>
<strong>Question 3:</strong>
<p>Which tense is commonly used in analytical exposition?</p>
<p><strong>Answer:</strong> Simple Present Tense.</p>
<strong>Question 4:</strong>
<p>What is the function of the thesis?</p>
<p><strong>Answer:</strong> To introduce the issue and present the writer's position.</p>
</div>

<h2>10. Summary</h2>
<ul>
<li>Analytical exposition presents an opinion supported by logical arguments.</li>
<li>Its social function is to persuade readers that the writer's point of view is reasonable.</li>
<li>Its structure consists of thesis, arguments, and reiteration.</li>
<li>The thesis introduces the issue and the writer's position.</li>
<li>Arguments provide reasons and supporting information.</li>
<li>Reiteration restates the writer's position.</li>
<li>It commonly uses Simple Present Tense, connectives, modal verbs, and cause-and-effect expressions.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '11')
                ->whereNotIn('title', $titles)
                ->delete();

            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '11',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Inggris Kelas 11.');
    }
}
