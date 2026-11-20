<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas10Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $materials = [
            [
                'title' => 'Descriptive Text',
                'content' => <<<'HTML'
<h2>1. Definition of Descriptive Text</h2>
<p>Descriptive text is a type of text that describes a particular person, place, animal, or object in detail. Its purpose is to help readers imagine and understand the characteristics of the subject. The description may include physical appearance, personality, location, condition, size, color, and other special characteristics.</p>
<p>This type of text is commonly used in everyday communication, books, tourism information, and educational materials. For example, we can describe a person by explaining their appearance and personality, or describe a place by explaining its location, atmosphere, and facilities.</p>

<h2>2. Social Function</h2>
<ul>
<li>To describe a specific person, place, animal, or object.</li>
<li>To provide detailed information about a subject.</li>
<li>To help readers visualize the subject being described.</li>
<li>To explain the characteristics, qualities, and appearance of something.</li>
<li>To give readers a clear impression of a particular subject.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Identification</td><td>Introduces the person, place, animal, or object being described. It tells readers what the subject is and gives general information about it.</td></tr>
<tr><td>Description</td><td>Explains the subject's characteristics, appearance, qualities, parts, habits, or special features in more detail.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Simple Present Tense: used to describe facts and general characteristics.</li>
<li>Adjectives: words that describe qualities, such as beautiful, tall, clean, friendly, and comfortable.</li>
<li>Specific nouns: refer to a particular subject, such as my school, Borobudur Temple, or my cat.</li>
<li>Relational verbs: such as is, am, are, and has.</li>
<li>Action verbs: used when describing activities or habits.</li>
<li>Descriptive phrases: provide additional details about the subject.</li>
</ul>

<h2>5. Simple Present Tense</h2>
<p>The Simple Present Tense is commonly used in descriptive text to describe facts, habits, and characteristics that are generally true. It helps readers understand the subject's current condition.</p>
<div class="lesson-visual">
<div class="visual-title">Sentence Patterns</div>
<div class="visual-equation">Subject + V1(s/es) + Object</div>
<p>Example: She has long hair.</p>
<div class="visual-equation">Subject + am/is/are + Adjective</div>
<p>Example: The classroom is clean.</p>
</div>

<h3>Examples</h3>
<table>
<thead><tr><th>Subject</th><th>To Be</th><th>Example</th></tr></thead>
<tbody>
<tr><td>I</td><td>am</td><td>I am friendly.</td></tr>
<tr><td>He / She / It</td><td>is</td><td>She is beautiful.</td></tr>
<tr><td>You / We / They</td><td>are</td><td>They are helpful.</td></tr>
</tbody>
</table>
<p>For ordinary verbs, add -s or -es when the subject is he, she, or it. For example, "She likes music" and "He watches television." For I, you, we, and they, use the base form of the verb.</p>

<h2>6. Example of Descriptive Text</h2>
<div class="lesson-example">
<strong>My School</strong>
<h3>Identification</h3>
<p>My school is SMA Negeri 1 Palembang. It is located in Palembang, South Sumatra. It is a comfortable place to study and develop knowledge. Many students study there every day.</p>
<h3>Description</h3>
<p>My school has many classrooms, a library, a laboratory, and a large school yard. The classrooms are clean and comfortable. The library contains many books that students can read to improve their knowledge.</p>
<p>The teachers are friendly and helpful. They explain lessons clearly and encourage students to participate in classroom activities. Students can study, read books, play sports, and participate in various extracurricular activities.</p>
<p>The school environment is also well maintained. Trees and plants make the school yard look fresh and beautiful. I feel happy and comfortable studying at my school.</p>
</div>

<h2>7. Vocabulary</h2>
<table>
<thead><tr><th>English</th><th>Indonesian</th></tr></thead>
<tbody>
<tr><td>Beautiful</td><td>Indah / Cantik</td></tr>
<tr><td>Friendly</td><td>Ramah</td></tr>
<tr><td>Clean</td><td>Bersih</td></tr>
<tr><td>Comfortable</td><td>Nyaman</td></tr>
<tr><td>Large</td><td>Besar / Luas</td></tr>
<tr><td>Small</td><td>Kecil</td></tr>
<tr><td>Helpful</td><td>Suka membantu</td></tr>
<tr><td>Quiet</td><td>Tenang</td></tr>
</tbody>
</table>

<h2>8. Tips for Writing Descriptive Text</h2>
<ol>
<li>Choose one specific subject that you want to describe.</li>
<li>Write an identification paragraph to introduce the subject.</li>
<li>Describe the subject's characteristics clearly and in an organized way.</li>
<li>Use adjectives and specific nouns to provide detailed information.</li>
<li>Use the Simple Present Tense to describe facts and characteristics.</li>
<li>Include relevant details so readers can imagine the subject.</li>
<li>Check grammar, spelling, and punctuation before finishing the text.</li>
</ol>

<h2>9. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the main purpose of descriptive text?</p>
<p><strong>Answer:</strong> To describe a particular person, place, animal, or object.</p>
<strong>Question 2:</strong>
<p>What tense is commonly used in descriptive text?</p>
<p><strong>Answer:</strong> Simple Present Tense.</p>
<strong>Question 3:</strong>
<p>Which part introduces the subject being described?</p>
<p><strong>Answer:</strong> Identification.</p>
<strong>Question 4:</strong>
<p>Give two examples of adjectives used in descriptive text.</p>
<p><strong>Answer:</strong> Beautiful and friendly.</p>
</div>

<h2>10. Summary</h2>
<ul>
<li>Descriptive text describes a specific person, place, animal, or object in detail.</li>
<li>Its social function is to help readers imagine and understand the subject.</li>
<li>Its generic structure consists of identification and description.</li>
<li>Identification introduces the subject, while description explains its characteristics.</li>
<li>It commonly uses Simple Present Tense, adjectives, specific nouns, and relational verbs.</li>
<li>Good descriptive writing uses clear and relevant details.</li>
</ul>
HTML
            ],
            [
                'title' => 'Recount Text',
                'content' => <<<'HTML'
<h2>1. Definition of Recount Text</h2>
<p>Recount text is a type of text that retells past events or experiences in chronological order. It tells readers what happened, when it happened, where it happened, and who was involved.</p>
<p>Recount text can describe personal experiences, holidays, school activities, historical events, or other events that have already occurred. The writer usually presents the events based on the order in which they happened so readers can follow the story easily.</p>

<h2>2. Social Function</h2>
<ul>
<li>To retell past experiences or events.</li>
<li>To inform readers about something that happened.</li>
<li>To share personal experiences and memories.</li>
<li>To document historical or important events.</li>
<li>To entertain readers through interesting experiences.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Orientation</td><td>Introduces who was involved, where the event happened, and when it happened.</td></tr>
<tr><td>Events</td><td>Describes the events in chronological order, from the first activity to the last activity.</td></tr>
<tr><td>Reorientation</td><td>Provides a closing statement, personal comment, or feeling about the experience.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Simple Past Tense: describes events that happened in the past.</li>
<li>Action verbs: visited, went, played, watched, enjoyed, and participated.</li>
<li>Time expressions: yesterday, last week, two days ago, and last month.</li>
<li>Chronological conjunctions: first, then, after that, next, and finally.</li>
<li>Personal pronouns: I, we, he, she, and they.</li>
<li>Adverbs of time and place: provide additional information about when and where an event occurred.</li>
</ul>

<h2>5. Simple Past Tense</h2>
<p>The Simple Past Tense is used to describe completed actions or events in the past. Regular verbs usually receive the ending -ed, while irregular verbs have special past forms that need to be memorized.</p>
<div class="lesson-visual">
<div class="visual-title">Sentence Pattern</div>
<div class="visual-equation">Subject + Verb 2 + Object</div>
<p>Example: I visited my grandmother yesterday.</p>
</div>

<h3>Regular and Irregular Verbs</h3>
<table>
<thead><tr><th>Verb 1</th><th>Verb 2</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>Visit</td><td>Visited</td><td>Mengunjungi</td></tr>
<tr><td>Play</td><td>Played</td><td>Bermain</td></tr>
<tr><td>Watch</td><td>Watched</td><td>Menonton</td></tr>
<tr><td>Go</td><td>Went</td><td>Pergi</td></tr>
<tr><td>Eat</td><td>Ate</td><td>Makan</td></tr>
<tr><td>See</td><td>Saw</td><td>Melihat</td></tr>
<tr><td>Buy</td><td>Bought</td><td>Membeli</td></tr>
</tbody>
</table>
<p>For negative sentences, use did not followed by the base form of the verb. For example: "I did not go to school yesterday." For questions, use Did at the beginning: "Did you visit your grandmother?"</p>

<h2>6. Example of Recount Text</h2>
<div class="lesson-example">
<strong>My Holiday in the Beach</strong>
<h3>Orientation</h3>
<p>Last Sunday, my family and I went to the beach. We left home early in the morning and arrived there at around eight o'clock. The weather was sunny and the sea looked beautiful.</p>
<h3>Events</h3>
<p>First, we walked along the beach and enjoyed the beautiful view. Then, my brother and I played with the sand and collected some small shells. After that, we ate lunch together near the beach.</p>
<p>In the afternoon, we swam in the water and took some pictures. Before going home, we cleaned the area where we had eaten and prepared our belongings.</p>
<h3>Reorientation</h3>
<p>It was a wonderful experience. I felt very happy because I could spend time with my family. I hope we can visit the beach again during the next holiday.</p>
</div>

<h2>7. Time Expressions</h2>
<table>
<thead><tr><th>Expression</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>Yesterday</td><td>Kemarin</td></tr>
<tr><td>Last week</td><td>Minggu lalu</td></tr>
<tr><td>Last month</td><td>Bulan lalu</td></tr>
<tr><td>Two days ago</td><td>Dua hari yang lalu</td></tr>
<tr><td>In the morning</td><td>Pada pagi hari</td></tr>
<tr><td>Finally</td><td>Akhirnya</td></tr>
</tbody>
</table>

<h2>8. Differences Between Recount and Descriptive Text</h2>
<table>
<thead><tr><th>Recount Text</th><th>Descriptive Text</th></tr></thead>
<tbody>
<tr><td>Retells past events or experiences.</td><td>Describes a specific subject.</td></tr>
<tr><td>Usually uses Simple Past Tense.</td><td>Usually uses Simple Present Tense.</td></tr>
<tr><td>Uses orientation, events, and reorientation.</td><td>Uses identification and description.</td></tr>
<tr><td>Focuses on the sequence of events.</td><td>Focuses on the characteristics of a subject.</td></tr>
</tbody>
</table>

<h2>9. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the purpose of recount text?</p>
<p><strong>Answer:</strong> To retell past experiences or events.</p>
<strong>Question 2:</strong>
<p>What is the past form of "go"?</p>
<p><strong>Answer:</strong> Went.</p>
<strong>Question 3:</strong>
<p>What is the first part of recount text called?</p>
<p><strong>Answer:</strong> Orientation.</p>
<strong>Question 4:</strong>
<p>What is the function of reorientation?</p>
<p><strong>Answer:</strong> To provide a closing statement or personal comment about the experience.</p>
</div>

<h2>10. Summary</h2>
<ul>
<li>Recount text retells past events or experiences in chronological order.</li>
<li>Its social function is to inform readers, share experiences, or document events.</li>
<li>Its structure consists of orientation, events, and reorientation.</li>
<li>It commonly uses Simple Past Tense and action verbs.</li>
<li>Time expressions and chronological conjunctions help organize events.</li>
<li>Regular verbs generally use -ed, while irregular verbs have special past forms.</li>
</ul>
HTML
            ],
            [
                'title' => 'Narrative Text',
                'content' => <<<'HTML'
<h2>1. Definition of Narrative Text</h2>
<p>Narrative text is a type of text that tells an imaginative or fictional story. It usually contains characters, conflicts, and events that entertain readers. A narrative may also communicate moral values or lessons through the actions and experiences of its characters.</p>
<p>Narrative texts can include fairy tales, legends, fables, myths, and folktales. Some stories are created from imagination, while others are inspired by traditional beliefs and cultural heritage.</p>

<h2>2. Social Function</h2>
<ul>
<li>To entertain readers through a story.</li>
<li>To share imaginative experiences.</li>
<li>To communicate moral values or lessons.</li>
<li>To introduce traditional stories and cultural heritage.</li>
<li>To develop readers' imagination and interest in reading.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Orientation</td><td>Introduces the characters, setting, time, and situation of the story.</td></tr>
<tr><td>Complication</td><td>Explains the problem or conflict faced by the characters. This section creates tension and makes the story interesting.</td></tr>
<tr><td>Resolution</td><td>Explains how the problem is solved and what happens to the characters at the end.</td></tr>
<tr><td>Reorientation / Coda</td><td>Optional closing section that may contain a moral lesson or message from the story.</td></tr>
</tbody>
</table>

<h2>4. Types of Narrative Text</h2>
<table>
<thead><tr><th>Type</th><th>Explanation</th><th>Example</th></tr></thead>
<tbody>
<tr><td>Fairy Tale</td><td>A fictional story that may contain magic, imaginary creatures, and extraordinary events.</td><td>Cinderella.</td></tr>
<tr><td>Fable</td><td>A story in which animals behave like humans and often teaches a moral lesson.</td><td>The Tortoise and the Hare.</td></tr>
<tr><td>Legend</td><td>A traditional story associated with a place or historical figure.</td><td>Malin Kundang.</td></tr>
<tr><td>Myth</td><td>A traditional story related to gods, supernatural beings, or ancient beliefs.</td><td>Stories about Greek gods.</td></tr>
<tr><td>Folktale</td><td>A traditional story passed down through generations within a community.</td><td>Timun Mas.</td></tr>
</tbody>
</table>

<h2>5. Language Features</h2>
<ul>
<li>Simple Past Tense: went, lived, saw, helped, and found.</li>
<li>Action verbs: ran, walked, opened, shouted, and escaped.</li>
<li>Time conjunctions: once upon a time, one day, then, after that, and finally.</li>
<li>Direct speech: dialogue between characters to make the story more interesting.</li>
<li>Adjectives: brave, kind, angry, beautiful, and clever.</li>
<li>Specific characters: names or descriptions of people and creatures in the story.</li>
</ul>

<h2>6. Example of Narrative Text</h2>
<div class="lesson-example">
<strong>The Lion and the Mouse</strong>
<h3>Orientation</h3>
<p>Once upon a time, a lion was sleeping in the forest. A little mouse accidentally ran across his body and woke him up. The lion became angry and caught the mouse with his large paw.</p>
<h3>Complication</h3>
<p>The lion wanted to eat the mouse. The mouse begged the lion to let it go and promised that one day it might help him. The lion laughed because he did not believe that such a small animal could help a powerful lion. However, he decided to release the mouse.</p>
<p>Several days later, the lion was trapped in a hunter's net. He roared loudly because he could not escape. The lion struggled, but the ropes were too strong for him.</p>
<h3>Resolution</h3>
<p>The little mouse heard the roar and came to help. It quickly bit the ropes with its sharp teeth until the net broke. Finally, the lion was free and thanked the mouse for saving him.</p>
<h3>Coda</h3>
<p>The lion learned that even a small creature can help someone much bigger. He realized that kindness and friendship are valuable.</p>
<strong>Moral Value:</strong>
<p>Never underestimate others. Kindness can come back to us in unexpected ways, and everyone has the ability to help others.</p>
</div>

<h2>7. Vocabulary</h2>
<table>
<thead><tr><th>English</th><th>Indonesian</th></tr></thead>
<tbody>
<tr><td>Once upon a time</td><td>Pada zaman dahulu</td></tr>
<tr><td>Forest</td><td>Hutan</td></tr>
<tr><td>Mouse</td><td>Tikus</td></tr>
<tr><td>Lion</td><td>Singa</td></tr>
<tr><td>Hunter</td><td>Pemburu</td></tr>
<tr><td>Escape</td><td>Melarikan diri</td></tr>
<tr><td>Brave</td><td>Berani</td></tr>
<tr><td>Kindness</td><td>Kebaikan</td></tr>
</tbody>
</table>

<h2>8. How to Write Narrative Text</h2>
<ol>
<li>Choose a story idea or theme.</li>
<li>Determine the characters, setting, and time of the story.</li>
<li>Introduce the situation through the orientation section.</li>
<li>Create a problem or conflict to make the story interesting.</li>
<li>Explain how the conflict is resolved.</li>
<li>Add a moral lesson or message if appropriate.</li>
<li>Check the grammar, vocabulary, and sequence of events.</li>
</ol>

<h2>9. Differences Between Narrative and Recount Text</h2>
<table>
<thead><tr><th>Narrative Text</th><th>Recount Text</th></tr></thead>
<tbody>
<tr><td>Focuses on telling a story, often fictional.</td><td>Focuses on retelling past experiences or events.</td></tr>
<tr><td>Contains orientation, complication, and resolution.</td><td>Contains orientation, events, and reorientation.</td></tr>
<tr><td>Usually has a conflict or problem.</td><td>Does not necessarily contain a conflict.</td></tr>
<tr><td>Often communicates a moral lesson.</td><td>Often shares information or personal experiences.</td></tr>
</tbody>
</table>

<h2>10. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the main purpose of narrative text?</p>
<p><strong>Answer:</strong> To entertain readers through a story.</p>
<strong>Question 2:</strong>
<p>Which part introduces the problem in a narrative text?</p>
<p><strong>Answer:</strong> Complication.</p>
<strong>Question 3:</strong>
<p>What does "Once upon a time" mean?</p>
<p><strong>Answer:</strong> Pada zaman dahulu.</p>
<strong>Question 4:</strong>
<p>What is the purpose of the coda?</p>
<p><strong>Answer:</strong> To provide an optional moral lesson or message from the story.</p>
</div>

<h2>11. Summary</h2>
<ul>
<li>Narrative text tells an imaginative or fictional story to entertain readers.</li>
<li>It may communicate moral values or lessons through the story.</li>
<li>Its structure consists of orientation, complication, resolution, and optional coda.</li>
<li>Common types include fairy tales, fables, legends, myths, and folktales.</li>
<li>It commonly uses Simple Past Tense, action verbs, time conjunctions, and adjectives.</li>
<li>A narrative story generally introduces characters, presents a conflict, and explains how the conflict is resolved.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '10')
                ->whereNotIn('title', $titles)
                ->delete();

            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '10',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Inggris Kelas 10.');
    }
}
