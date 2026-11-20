<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaInggrisKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Inggris')->firstOrFail();

        $materials = [
            [
                'title' => 'News Item Text',
                'content' => <<<'HTML'
<h2>1. Definition of News Item Text</h2>
<p>News item text is a type of text that reports important or recent events that are considered newsworthy. It provides information about events that have happened or are currently happening and are considered interesting or significant to the public. News item text can be found in newspapers, magazines, television broadcasts, radio programs, and online news platforms.</p>
<p>The main characteristic of news item text is its focus on delivering factual information. The writer or journalist presents the event objectively by explaining what happened, who was involved, when and where it occurred, why it happened, and how the event took place. The information should be accurate, relevant, and supported by reliable sources.</p>
<p>News item text does not primarily aim to entertain readers or express personal opinions. Instead, it helps readers understand important events happening around them, both locally and internationally.</p>

<h2>2. Social Function</h2>
<ul>
<li>To inform readers about important events happening in society.</li>
<li>To provide factual information about recent incidents and developments.</li>
<li>To report events that are interesting or significant to the public.</li>
<li>To increase public awareness of social, educational, political, economic, and environmental issues.</li>
<li>To deliver information from reliable sources so readers can understand an event accurately.</li>
<li>To help readers stay updated about current situations and developments.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Main Event</td><td>Introduces the main event or the most important information. This section usually explains what happened and gives the essential details of the news.</td></tr>
<tr><td>Elaboration</td><td>Provides additional details about the event, including how, when, and where it happened, who was involved, and what caused the incident.</td></tr>
<tr><td>Source</td><td>Identifies the source of information, such as witnesses, officials, experts, institutions, or news agencies. This section supports the credibility of the report.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Simple Past Tense: used to report events that happened in the past, for example, announced, visited, participated, and discovered.</li>
<li>Action verbs: describe activities or actions performed by people, such as organized, conducted, helped, and built.</li>
<li>Reporting verbs: used to report statements from sources, such as said, stated, explained, reported, and confirmed.</li>
<li>Adverbs of time and place: provide information about when and where an event occurred, such as yesterday, last week, on Monday, and in Jakarta.</li>
<li>Direct and indirect speech: present statements or information from people involved in an event.</li>
<li>Specific participants: refer to particular people, organizations, places, or groups involved in the reported event.</li>
<li>Factual language: uses objective expressions and avoids unsupported personal opinions.</li>
</ul>

<h2>5. Elements of News</h2>
<p>A news report commonly answers six important questions known as 5W+1H. These elements help readers understand the complete information about an event.</p>
<table>
<thead><tr><th>Element</th><th>Question</th></tr></thead>
<tbody>
<tr><td>What</td><td>What happened? Identifies the main event being reported.</td></tr>
<tr><td>Who</td><td>Who was involved? Identifies the people, groups, or organizations related to the event.</td></tr>
<tr><td>When</td><td>When did it happen? Explains the time or date of the event.</td></tr>
<tr><td>Where</td><td>Where did it happen? Identifies the location of the event.</td></tr>
<tr><td>Why</td><td>Why did it happen? Explains the reasons or causes behind the event, when known.</td></tr>
<tr><td>How</td><td>How did it happen? Describes the process or circumstances of the event.</td></tr>
</tbody>
</table>

<h2>6. Example of News Item Text</h2>
<div class="lesson-example">
<strong>Students Participate in a School Environmental Program</strong>
<h3>Main Event</h3>
<p>A group of students participated in an environmental program at their school on Friday. The activity aimed to encourage students to maintain a clean and healthy environment. The program was organized by the school committee and involved students from several classes.</p>
<h3>Elaboration</h3>
<p>During the activity, students cleaned classrooms, collected plastic waste, and planted flowers around the school yard. They also separated organic and inorganic waste to make recycling easier. Teachers guided the students and explained the importance of keeping the school environment clean.</p>
<p>The activity started in the morning and continued until midday. Students worked together in groups and divided responsibilities to complete the activities. The program also included a short educational session about reducing plastic waste and protecting the environment.</p>
<h3>Source</h3>
<p>According to the school committee, the environmental program received positive responses from students and teachers. The committee stated that similar activities are expected to become a regular program to develop environmental awareness among students.</p>
</div>

<h2>7. Direct and Indirect Speech</h2>
<p>Direct speech reports someone's exact words by using quotation marks. It is commonly used when a journalist wants to present a statement exactly as it was spoken by a source.</p>
<p>Indirect speech reports the meaning of what someone said without repeating the exact words. In indirect speech, pronouns, verb tenses, and time expressions may change depending on the context.</p>
<table>
<thead><tr><th>Direct Speech</th><th>Indirect Speech</th></tr></thead>
<tbody>
<tr><td>She said, "I am happy."</td><td>She said that she was happy.</td></tr>
<tr><td>He said, "I visited the school."</td><td>He said that he had visited the school.</td></tr>
<tr><td>They said, "We will join."</td><td>They said that they would join.</td></tr>
<tr><td>The teacher said, "The students are studying."</td><td>The teacher said that the students were studying.</td></tr>
</tbody>
</table>

<h2>8. Tips for Writing News Item Text</h2>
<ol>
<li>Choose an important or interesting event that deserves public attention.</li>
<li>Collect accurate information from reliable sources, such as official statements, witnesses, or trusted news organizations.</li>
<li>Identify the main facts using the 5W+1H elements.</li>
<li>Write the main event in the opening paragraph so readers immediately understand the most important information.</li>
<li>Add details in the elaboration section to explain the circumstances and development of the event.</li>
<li>Include information about the source to support the credibility of the news.</li>
<li>Use factual, objective, and clear language.</li>
<li>Check the information, grammar, spelling, and punctuation before publishing the report.</li>
</ol>

<h2>9. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the main purpose of news item text?</p>
<p><strong>Answer:</strong> To inform readers about important or recent events using factual information.</p>
<strong>Question 2:</strong>
<p>What are the three generic structures of news item text?</p>
<p><strong>Answer:</strong> Main event, elaboration, and source.</p>
<strong>Question 3:</strong>
<p>Which tense is commonly used to report events that happened in the past?</p>
<p><strong>Answer:</strong> Simple Past Tense.</p>
<strong>Question 4:</strong>
<p>What does 5W+1H stand for?</p>
<p><strong>Answer:</strong> What, Who, When, Where, Why, and How.</p>
<strong>Question 5:</strong>
<p>Why should a news report include reliable sources?</p>
<p><strong>Answer:</strong> To support the accuracy and credibility of the information being reported.</p>
</div>

<h2>10. Summary</h2>
<ul>
<li>News item text is a type of text used to report important or recent events.</li>
<li>Its main social function is to inform readers about events that are considered newsworthy.</li>
<li>News item text has three generic structures: main event, elaboration, and source.</li>
<li>The 5W+1H elements help provide complete information about an event.</li>
<li>It commonly uses Simple Past Tense, action verbs, reporting verbs, and adverbs of time and place.</li>
<li>Direct and indirect speech are used to present statements from sources.</li>
<li>News reports should be factual, objective, accurate, and supported by reliable sources.</li>
</ul>
HTML
            ],

            [
                'title' => 'Explanation Text',
                'content' => <<<'HTML'
<h2>1. Definition of Explanation Text</h2>
<p>Explanation text is a type of text that explains how or why a natural, scientific, or social phenomenon happens. It describes the processes, causes, and effects behind an event in a logical and organized way. This type of text helps readers understand why something occurs and how a particular process takes place.</p>
<p>Explanation text is commonly found in science books, educational articles, magazines, and informational websites. Topics may include natural phenomena such as rain, earthquakes, and volcanic eruptions, as well as scientific processes such as photosynthesis, the water cycle, and the formation of clouds.</p>
<p>Unlike procedure text, which gives instructions on how to do or make something, explanation text focuses on describing why or how a phenomenon occurs. The information is generally based on facts, observations, and scientific explanations.</p>

<h2>2. Social Function</h2>
<ul>
<li>To explain how a natural, scientific, or social phenomenon occurs.</li>
<li>To describe the causes and effects of an event.</li>
<li>To provide scientific or factual information to readers.</li>
<li>To help readers understand a process through logical explanations.</li>
<li>To increase knowledge about events and phenomena in everyday life.</li>
<li>To explain the relationship between different stages in a process.</li>
</ul>

<h2>3. Types of Explanation Text</h2>
<table>
<thead><tr><th>Type</th><th>Explanation</th><th>Example</th></tr></thead>
<tbody>
<tr><td>Natural phenomenon</td><td>Explains events that occur naturally in the environment and are influenced by natural processes.</td><td>Rain, earthquakes, volcanic eruptions, and floods.</td></tr>
<tr><td>Scientific process</td><td>Explains processes related to science, biology, chemistry, or physics.</td><td>Photosynthesis, the water cycle, and the formation of energy.</td></tr>
<tr><td>Social phenomenon</td><td>Explains events or processes that happen in society and influence human life.</td><td>Urbanization, social changes, and population growth.</td></tr>
</tbody>
</table>

<h2>4. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>General Statement</td><td>Introduces the phenomenon being discussed. It provides general information about the topic and helps readers understand what will be explained.</td></tr>
<tr><td>Sequenced Explanations</td><td>Explains the process or causes in a logical sequence. This section describes the stages, reasons, and relationships between events.</td></tr>
<tr><td>Closing</td><td>Provides a concluding statement or additional information about the phenomenon, if needed.</td></tr>
</tbody>
</table>

<h2>5. Language Features</h2>
<ul>
<li>Simple Present Tense: used to explain general facts, scientific information, and processes that usually occur.</li>
<li>Passive voice: emphasizes the process or result rather than the person performing the action.</li>
<li>Technical terms: uses scientific or subject-specific vocabulary related to the phenomenon being discussed.</li>
<li>Causal conjunctions: connect causes and effects, such as because, therefore, as a result, and consequently.</li>
<li>Temporal conjunctions: explain the sequence of events, such as first, next, then, after that, and finally.</li>
<li>Action verbs: describe activities or processes, such as evaporates, rises, condenses, melts, and falls.</li>
<li>Noun phrases: provide specific information about objects or processes, such as water vapor, solar energy, and atmospheric pressure.</li>
</ul>

<h2>6. Example of Explanation Text</h2>
<div class="lesson-example">
<strong>Title: How Does Rain Happen?</strong>
<h3>General Statement</h3>
<p>Rain is a natural phenomenon that occurs as part of the water cycle. It happens when water droplets in clouds become heavy enough to fall to the Earth's surface. Rain is important because it provides fresh water for plants, animals, and human activities.</p>
<h3>Sequenced Explanations</h3>
<p>First, heat from the sun causes water from oceans, rivers, lakes, and other bodies of water to evaporate into the atmosphere. This process changes liquid water into water vapor.</p>
<p>Next, the water vapor rises into the atmosphere and reaches cooler areas. As the temperature decreases, the water vapor undergoes condensation and changes into tiny water droplets. These droplets gather together and form clouds.</p>
<p>As more water droplets gather, they combine and become larger. When the droplets become too heavy to remain suspended in the clouds, gravity causes them to fall toward the Earth's surface as rain.</p>
<h3>Closing</h3>
<p>Rain is an important part of the water cycle because it helps maintain the availability of water on Earth. It supports agriculture, provides water for living organisms, and helps maintain the balance of natural ecosystems.</p>
</div>

<h2>7. The Water Cycle Vocabulary</h2>
<p>Understanding vocabulary related to the water cycle helps readers understand explanation texts about natural phenomena.</p>
<table>
<thead><tr><th>English</th><th>Indonesian</th></tr></thead>
<tbody>
<tr><td>Evaporation</td><td>Penguapan</td></tr>
<tr><td>Condensation</td><td>Pengembunan</td></tr>
<tr><td>Precipitation</td><td>Presipitasi / Turunnya hujan</td></tr>
<tr><td>Water vapor</td><td>Uap air</td></tr>
<tr><td>Cloud</td><td>Awan</td></tr>
<tr><td>Atmosphere</td><td>Atmosfer</td></tr>
<tr><td>Surface</td><td>Permukaan</td></tr>
<tr><td>Gravity</td><td>Gravitasi</td></tr>
<tr><td>Temperature</td><td>Suhu</td></tr>
<tr><td>Water cycle</td><td>Siklus air</td></tr>
</tbody>
</table>

<h2>8. Cause and Effect Expressions</h2>
<p>Cause and effect expressions are used to explain the relationship between an event and the reason it happens. These expressions are important because explanation text often describes the causes and consequences of a phenomenon.</p>
<table>
<thead><tr><th>Expression</th><th>Meaning</th></tr></thead>
<tbody>
<tr><td>Because</td><td>Karena</td></tr>
<tr><td>Since</td><td>Karena / Sejak</td></tr>
<tr><td>Therefore</td><td>Oleh karena itu</td></tr>
<tr><td>As a result</td><td>Akibatnya</td></tr>
<tr><td>Consequently</td><td>Akibatnya / Dengan demikian</td></tr>
<tr><td>Due to</td><td>Disebabkan oleh</td></tr>
</tbody>
</table>

<h2>9. Differences Between Explanation and Procedure Text</h2>
<table>
<thead><tr><th>Explanation Text</th><th>Procedure Text</th></tr></thead>
<tbody>
<tr><td>Explains how or why a phenomenon occurs.</td><td>Explains how to do or make something.</td></tr>
<tr><td>Focuses on processes, causes, and effects.</td><td>Focuses on instructions and steps.</td></tr>
<tr><td>Usually uses general facts and scientific explanations.</td><td>Usually uses commands or imperative sentences.</td></tr>
<tr><td>Example: How rain happens.</td><td>Example: How to make tea.</td></tr>
</tbody>
</table>

<h2>10. Steps to Write Explanation Text</h2>
<ol>
<li>Choose a natural, scientific, or social phenomenon to explain.</li>
<li>Collect accurate information from books, articles, or reliable sources.</li>
<li>Understand the causes and processes behind the phenomenon.</li>
<li>Write a general statement introducing the topic.</li>
<li>Explain the process or causes in a logical and chronological order.</li>
<li>Use appropriate technical vocabulary and connecting expressions.</li>
<li>Add a closing statement if it is necessary to strengthen the explanation.</li>
<li>Check the accuracy of the information, grammar, spelling, and organization.</li>
</ol>

<h2>11. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the purpose of explanation text?</p>
<p><strong>Answer:</strong> To explain how or why a natural, scientific, or social phenomenon occurs.</p>
<strong>Question 2:</strong>
<p>What are the main parts of explanation text?</p>
<p><strong>Answer:</strong> General statement and sequenced explanations, sometimes followed by a closing.</p>
<strong>Question 3:</strong>
<p>What does "evaporation" mean in Indonesian?</p>
<p><strong>Answer:</strong> Penguapan.</p>
<strong>Question 4:</strong>
<p>Which tense is commonly used in explanation text?</p>
<p><strong>Answer:</strong> Simple Present Tense.</p>
<strong>Question 5:</strong>
<p>What is the difference between explanation text and procedure text?</p>
<p><strong>Answer:</strong> Explanation text describes how or why a phenomenon occurs, while procedure text gives instructions on how to do or make something.</p>
</div>

<h2>12. Summary</h2>
<ul>
<li>Explanation text explains how or why a natural, scientific, or social phenomenon happens.</li>
<li>Its social function is to provide factual information and help readers understand a process.</li>
<li>There are three common types: natural phenomenon, scientific process, and social phenomenon.</li>
<li>Its generic structure consists of general statement, sequenced explanations, and an optional closing.</li>
<li>It commonly uses Simple Present Tense, passive voice, technical terms, and causal conjunctions.</li>
<li>Temporal conjunctions help explain the sequence of events in a process.</li>
<li>Cause and effect expressions explain the relationship between reasons and consequences.</li>
<li>Explanation text focuses on explaining phenomena, while procedure text focuses on giving instructions.</li>
</ul>
HTML
            ],

            [
                'title' => 'Discussion Text',
                'content' => <<<'HTML'
<h2>1. Definition of Discussion Text</h2>
<p>Discussion text is a type of text that presents different points of view about an issue. It discusses arguments for and against a particular topic before reaching a conclusion or recommendation. This text allows readers to understand that an issue may have more than one perspective.</p>
<p>Discussion text commonly discusses topics related to education, technology, health, the environment, social life, and other issues that create different opinions in society. The writer presents supporting and opposing arguments in a balanced way so readers can consider the advantages and disadvantages of the issue.</p>
<p>The purpose is not simply to show which opinion is correct. Instead, discussion text encourages readers to think critically, compare arguments, evaluate information, and develop their own understanding before forming a conclusion.</p>

<h2>2. Social Function</h2>
<ul>
<li>To present different opinions about an issue.</li>
<li>To examine the advantages and disadvantages of a particular topic.</li>
<li>To encourage readers to think critically before making decisions.</li>
<li>To provide a balanced view of an issue from different perspectives.</li>
<li>To help readers understand the reasons behind supporting and opposing opinions.</li>
<li>To develop the ability to evaluate arguments and reach reasonable conclusions.</li>
</ul>

<h2>3. Generic Structure</h2>
<table>
<thead><tr><th>Structure</th><th>Explanation</th></tr></thead>
<tbody>
<tr><td>Issue</td><td>Introduces the topic or problem being discussed. It explains the background of the issue and why it is important to consider different opinions.</td></tr>
<tr><td>Arguments For</td><td>Provides reasons, explanations, examples, and evidence supporting the issue or one particular point of view.</td></tr>
<tr><td>Arguments Against</td><td>Provides reasons, explanations, examples, and evidence opposing the issue or presenting disadvantages.</td></tr>
<tr><td>Conclusion or Recommendation</td><td>Summarizes the discussion and may present a final opinion or recommendation based on the arguments presented.</td></tr>
</tbody>
</table>

<h2>4. Language Features</h2>
<ul>
<li>Simple Present Tense: discusses general facts, opinions, and situations that are relevant to the issue.</li>
<li>Contrastive conjunctions: show differences between opinions, such as however, although, on the other hand, and in contrast.</li>
<li>Connectives: organize arguments in a logical sequence, such as firstly, secondly, furthermore, moreover, and finally.</li>
<li>Modal verbs: express possibility, advice, or obligation, such as should, could, may, and must.</li>
<li>Opinion expressions: introduce different points of view, such as some people believe, others argue, and in my opinion.</li>
<li>Cause and effect expressions: explain reasons and consequences, such as because, therefore, and as a result.</li>
<li>Evaluative words: describe the positive or negative aspects of an issue, such as beneficial, harmful, effective, and disadvantageous.</li>
</ul>

<h2>5. Useful Expressions</h2>
<table>
<thead><tr><th>English</th><th>Indonesian</th></tr></thead>
<tbody>
<tr><td>On the one hand</td><td>Di satu sisi</td></tr>
<tr><td>On the other hand</td><td>Di sisi lain</td></tr>
<tr><td>Some people believe that...</td><td>Beberapa orang berpendapat bahwa...</td></tr>
<tr><td>However</td><td>Namun</td></tr>
<tr><td>In contrast</td><td>Sebaliknya</td></tr>
<tr><td>Furthermore</td><td>Selain itu</td></tr>
<tr><td>In my opinion</td><td>Menurut pendapat saya</td></tr>
<tr><td>In conclusion</td><td>Kesimpulannya</td></tr>
</tbody>
</table>

<h2>6. Example of Discussion Text</h2>
<div class="lesson-example">
<strong>Title: Should Students Use Smartphones at School?</strong>
<h3>Issue</h3>
<p>Smartphones have become an important part of daily life. Many students use smartphones to communicate, search for information, and access educational materials. However, the use of smartphones at school remains a topic of discussion because these devices can provide benefits but may also create distractions during learning activities.</p>
<h3>Arguments For</h3>
<p>Some people believe that smartphones can support learning. Students can use educational applications, access online information, read digital books, and communicate with teachers when necessary. These features make it easier for students to find additional learning resources outside textbooks.</p>
<p>Furthermore, smartphones can help students develop digital skills that are useful in modern education. By using technology responsibly, students can learn how to search for information, evaluate digital sources, and complete school assignments more efficiently.</p>
<h3>Arguments Against</h3>
<p>On the other hand, smartphones can distract students during lessons. Social media, games, and unrelated notifications may reduce concentration and prevent students from paying attention to the teacher.</p>
<p>In addition, excessive smartphone use may encourage students to depend too much on digital devices. Some students may also use their smartphones to access inappropriate content or communicate during examinations.</p>
<h3>Conclusion</h3>
<p>In conclusion, smartphones can be useful learning tools when used responsibly. Schools should establish clear rules so that students can benefit from technology without disturbing the learning process. Teachers and parents also need to guide students in developing healthy and responsible digital habits.</p>
</div>

<h2>7. Advantages and Disadvantages</h2>
<table>
<thead><tr><th>Advantages</th><th>Disadvantages</th></tr></thead>
<tbody>
<tr><td>Provides access to educational resources and digital learning materials.</td><td>Can distract students during lessons.</td></tr>
<tr><td>Supports communication between students and teachers.</td><td>May encourage excessive screen time.</td></tr>
<tr><td>Develops digital skills and technology literacy.</td><td>Can create dependence on technology.</td></tr>
<tr><td>Helps students complete assignments and find information.</td><td>May provide access to inappropriate content if not supervised.</td></tr>
</tbody>
</table>

<h2>8. Discussion Text vs Analytical Exposition</h2>
<table>
<thead><tr><th>Discussion Text</th><th>Analytical Exposition</th></tr></thead>
<tbody>
<tr><td>Presents arguments from different sides of an issue.</td><td>Supports one main point of view.</td></tr>
<tr><td>Contains arguments for and arguments against.</td><td>Contains arguments supporting the thesis.</td></tr>
<tr><td>Encourages readers to consider different perspectives.</td><td>Attempts to convince readers that the writer's opinion is reasonable.</td></tr>
<tr><td>May end with a conclusion or recommendation.</td><td>Usually ends with reiteration.</td></tr>
</tbody>
</table>

<h2>9. Steps to Write Discussion Text</h2>
<ol>
<li>Choose an issue that has different points of view and is relevant to the readers.</li>
<li>Introduce the issue clearly and explain its background.</li>
<li>Collect arguments supporting the issue from reliable sources.</li>
<li>Collect arguments opposing the issue to provide another perspective.</li>
<li>Present both sides fairly and logically without ignoring important information.</li>
<li>Use examples, facts, and explanations to strengthen each argument.</li>
<li>Write a conclusion or recommendation based on the discussion.</li>
<li>Check grammar, organization, spelling, and the balance of the arguments.</li>
</ol>

<h2>10. Practice Questions</h2>
<div class="lesson-example">
<strong>Question 1:</strong>
<p>What is the main purpose of discussion text?</p>
<p><strong>Answer:</strong> To present different points of view about an issue and help readers understand various perspectives.</p>
<strong>Question 2:</strong>
<p>What are the two main types of arguments in discussion text?</p>
<p><strong>Answer:</strong> Arguments for and arguments against.</p>
<strong>Question 3:</strong>
<p>What does "on the other hand" mean?</p>
<p><strong>Answer:</strong> Di sisi lain.</p>
<strong>Question 4:</strong>
<p>Why should discussion text present arguments from different sides?</p>
<p><strong>Answer:</strong> To provide a balanced explanation and help readers evaluate an issue from different perspectives.</p>
<strong>Question 5:</strong>
<p>What is the difference between discussion text and analytical exposition?</p>
<p><strong>Answer:</strong> Discussion text presents different points of view, while analytical exposition focuses on supporting one main opinion through arguments.</p>
</div>

<h2>11. Summary</h2>
<ul>
<li>Discussion text presents different points of view about an issue.</li>
<li>Its main purpose is to help readers understand various perspectives before forming an opinion.</li>
<li>Its generic structure consists of issue, arguments for, arguments against, and conclusion or recommendation.</li>
<li>Arguments for explain the supporting opinions, while arguments against explain opposing opinions.</li>
<li>It commonly uses Simple Present Tense, contrastive conjunctions, connectives, modal verbs, and opinion expressions.</li>
<li>A good discussion text presents arguments fairly, logically, and with relevant supporting information.</li>
<li>Discussion text differs from analytical exposition because it presents multiple perspectives rather than focusing on one main point of view.</li>
<li>The conclusion summarizes the discussion and may provide a recommendation.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '12')
                ->whereNotIn('title', $titles)
                ->delete();

            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '12',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Inggris Kelas 12.');
    }
}
