<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Fill the site with realistic demo users, articles and comments.
     * Run it with: php artisan db:seed --class=DemoSeeder
     *
     * Safe to run more than once: firstOrCreate() never makes duplicates.
     *
     * Note: seeders run with mass-assignment protection switched off,
     * so here we can fill columns that aren't in $fillable (bio, user_id, created_at).
     */
    public function run(): void
    {
        // Posts need categories, so make sure they exist first
        $this->call(CategorySeeder::class);

        // Every demo user gets the same password: "password".
        // We hash it once here instead of 6 times inside the loop.
        $password = Hash::make('password');

        // 1. Create the demo users
        foreach ($this->users() as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],   // look for a user with this email...
                [                               // ...if there isn't one, create it with these values
                    'name' => $data['name'],
                    'bio' => $data['bio'],
                    'password' => $password,
                ]
            );
        }

        // 2. Create the demo posts
        foreach ($this->posts() as $data) {
            $author = User::where('email', $data['author'])->first();
            $category = Category::where('name', $data['category'])->first();

            // e.g. "12 days ago", so the posts are spread over the last 2 months
            $date = now()->subDays($data['days_ago']);

            Post::firstOrCreate(
                ['title' => $data['title']],
                [
                    'user_id' => $author->id,
                    'category_id' => $category->id,
                    // implode() joins the paragraphs with a blank line between them
                    'body' => implode("\n\n", $data['paragraphs']),
                    'created_at' => $date,
                    'updated_at' => $date,
                ]
            );
        }

        // 3. Create the demo comments: 0 to 3 per post, written by the OTHER demo users
        $demoUsers = User::whereIn('email', array_column($this->users(), 'email'))->orderBy('id')->get();
        $texts = $this->commentTexts();

        foreach ($this->posts() as $postNumber => $data) {
            $post = Post::where('title', $data['title'])->first();

            // The demo users who did NOT write this post (nobody comments on their own article)
            $others = $demoUsers->where('id', '!=', $post->user_id)->values();

            // A fixed pattern instead of random choices, so running the seeder again
            // finds the same comments (and firstOrCreate creates nothing new).
            // % means "remainder": 0 % 4 = 0, 1 % 4 = 1, ... 4 % 4 = 0 again.
            // Each author's posts are listed newest first, so their NEWEST post
            // gets 3 comments, then 2, 1 and 0 (the home page shows the newest posts first).
            $howMany = 3 - ($postNumber % 4);   // 3, 2, 1, 0, 3, 2, 1, 0, ...

            for ($i = 0; $i < $howMany; $i++) {
                // A few hours after the post was published
                $date = $post->created_at->copy()->addHours(($i + 1) * 5);

                Comment::firstOrCreate(
                    [
                        'post_id' => $post->id,
                        'user_id' => $others[($postNumber + $i) % $others->count()]->id,
                        'body' => $texts[($postNumber + $i) % count($texts)],
                    ],
                    ['created_at' => $date, 'updated_at' => $date]
                );
            }
        }
    }

    /**
     * Comment texts that fit any article.
     */
    private function commentTexts(): array
    {
        return [
            "This is really helpful, thanks for sharing!",
            "I wish I had read this in my first year.",
            "Saving this for exam season.",
            "Great tips. The second point worked really well for me too.",
            "Do you have any websites or books you'd recommend to learn more?",
            "Clear and easy to follow. Thank you for writing this!",
            "I tried something similar last semester and it made a big difference.",
            "Sharing this with my study group right now.",
            "Interesting! I had never thought about it this way.",
            "Thanks! Could you write a follow-up with more examples?",
        ];
    }

    /**
     * The demo users. Emails end in .test, a domain that can never be real.
     */
    private function users(): array
    {
        return [
            [
                'name' => 'Alex Lin',
                'email' => 'alex@uniblog.test',
                'bio' => 'Junior Computer Science student passionate about open-source tooling, web development, and practical study guides for group projects.',
            ],
            [
                'name' => 'Maya Patel',
                'email' => 'maya@uniblog.test',
                'bio' => 'Final-year Business student. I write about internships, CVs and getting ready for your first job.',
            ],
            [
                'name' => 'Daniel Brooks',
                'email' => 'daniel@uniblog.test',
                'bio' => 'Psychology student who loves learning about how we learn. Sharing study techniques that actually work.',
            ],
            [
                'name' => 'Sofia Morales',
                'email' => 'sofia@uniblog.test',
                'bio' => 'Electrical Engineering student, home lab builder and Linux fan.',
            ],
            [
                'name' => "Liam O'Connor",
                'email' => 'liam@uniblog.test',
                'bio' => 'Architecture student balancing studio projects with a part-time job at the campus cafe.',
            ],
            [
                'name' => 'Chloe Bennett',
                'email' => 'chloe@uniblog.test',
                'bio' => 'Data Science student. Python, Jupyter notebooks and too much coffee.',
            ],
        ];
    }

    /**
     * The demo posts: 4 per user, across all 5 categories.
     */
    private function posts(): array
    {
        return [
            // ---------- Alex Lin ----------
            [
                'author' => 'alex@uniblog.test',
                'category' => 'Programming',
                'title' => 'Getting Started with Git and GitHub',
                'days_ago' => 2,
                'paragraphs' => [
                    "Every computer science student reaches the same moment: your first group project, where everyone emails zip files called final_v2_REAL.zip and nothing works. Learning Git early saves you from that.",
                    "Git keeps a history of every change you make, like snapshots of your project. If something breaks, you can go back to the last version that worked. GitHub stores that history online so your whole team can work on the same code.",
                    "Start small: git init, git add, git commit and git log are enough for your own projects. Once you're comfortable, learn branches and pull requests. Your future teammates will thank you.",
                ],
            ],
            [
                'author' => 'alex@uniblog.test',
                'category' => 'Technology',
                'title' => 'Setting Up a Fast Linux Dev Environment',
                'days_ago' => 16,
                'paragraphs' => [
                    "A good development setup makes lab assignments much less painful. Mine is simple: a lightweight terminal, a good code editor and a few small scripts.",
                    "The biggest time saver was setting up SSH keys for GitHub. No more typing passwords every time you push. The second was keeping my configuration files in a Git repository, so a new laptop takes ten minutes to set up instead of a whole evening.",
                    "You don't need to install Linux on your laptop to try this. WSL on Windows gives you a real Linux terminal in a few clicks.",
                ],
            ],
            [
                'author' => 'alex@uniblog.test',
                'category' => 'University Life',
                'title' => 'Lessons From My First Campus Hackathon',
                'days_ago' => 30,
                'paragraphs' => [
                    "Last month my team entered our first 24-hour hackathon. We had big plans: a mobile app, a website and an AI chatbot. By midnight we had none of them working.",
                    "At 2 a.m. we made the best decision of the weekend: we cut everything except one feature and made it work properly. The judges cared much more about a working demo than a long feature list.",
                    "My advice: plan less, build one thing, and sleep at least four hours. A tired team makes the same bug three times.",
                ],
            ],
            [
                'author' => 'alex@uniblog.test',
                'category' => 'Programming',
                'title' => 'Building Your First REST API with Laravel',
                'days_ago' => 45,
                'paragraphs' => [
                    "An API lets other programs talk to your application. Instead of returning HTML pages, it returns data, usually in JSON format.",
                    "Laravel makes this surprisingly easy. You define a route, write a controller method, and return a model or a collection. Laravel turns it into JSON for you automatically.",
                    "Try building a small API for a to-do list: list tasks, add a task and delete a task. Test it with a tool like Postman, and you will understand how most modern apps work behind the scenes.",
                ],
            ],

            // ---------- Maya Patel ----------
            [
                'author' => 'maya@uniblog.test',
                'category' => 'Career',
                'title' => 'How I Prepared for My First Internship',
                'days_ago' => 4,
                'paragraphs' => [
                    "From campus career fairs to mock interviews, here is the timeline that helped me land my first internship.",
                    "I started three months early. I updated my CV, asked a senior student to review it, and practised answering common interview questions out loud. Saying answers out loud feels strange, but it makes a huge difference.",
                    "Most importantly, I applied to many places. I sent 25 applications and got 3 interviews. Rejection is normal, so don't take it personally.",
                ],
            ],
            [
                'author' => 'maya@uniblog.test',
                'category' => 'Career',
                'title' => 'How to Write a CV With No Work Experience',
                'days_ago' => 18,
                'paragraphs' => [
                    "Everyone starts with an empty CV. The trick is to show what you can do, not only where you have worked.",
                    "Add your university projects, group work, volunteering and any clubs you lead. For each one, write what you did and what the result was, for example 'built a website for the student society used by 200 members'.",
                    "Keep it to one page, use a clean layout, and check your spelling twice. A small typo can cost you an interview.",
                ],
            ],
            [
                'author' => 'maya@uniblog.test',
                'category' => 'Career',
                'title' => 'Networking at Career Fairs Without Feeling Awkward',
                'days_ago' => 32,
                'paragraphs' => [
                    "Career fairs can feel scary, especially if you're shy. Here is what helped me.",
                    "Before the fair, pick five companies you really care about and read about them. Prepare one simple question for each. Recruiters remember students who ask real questions.",
                    "After the conversation, ask for their email or LinkedIn and send a short thank-you message the same day. That small step puts you ahead of most students.",
                ],
            ],
            [
                'author' => 'maya@uniblog.test',
                'category' => 'University Life',
                'title' => 'Group Projects: How to Divide the Work Fairly',
                'days_ago' => 48,
                'paragraphs' => [
                    "Almost everyone has a group project horror story. Most of them start the same way: nobody agreed who does what.",
                    "In the first meeting, split the project into small tasks and write each person's name next to their tasks in a shared document. Add a deadline for each task, a few days before the real deadline.",
                    "Meet for 15 minutes every week to check progress. Problems are much easier to fix in week two than the night before submission.",
                ],
            ],

            // ---------- Daniel Brooks ----------
            [
                'author' => 'daniel@uniblog.test',
                'category' => 'Education',
                'title' => 'Active Recall Strategies for Final Exams',
                'days_ago' => 6,
                'paragraphs' => [
                    "Re-reading your lecture slides feels productive, but research shows it is one of the weakest ways to study.",
                    "Active recall means testing yourself instead of reading. Close your notes and try to write down everything you remember about a topic. Then check what you missed.",
                    "Flashcards, practice questions and explaining a topic to a friend all use active recall. Combine it with spaced repetition and you will remember much more with less time.",
                ],
            ],
            [
                'author' => 'daniel@uniblog.test',
                'category' => 'Education',
                'title' => 'The Pomodoro Technique, Honestly Reviewed',
                'days_ago' => 20,
                'paragraphs' => [
                    "The Pomodoro Technique is simple: work for 25 minutes, take a 5-minute break, and repeat. I used it for a whole semester.",
                    "What worked: it made starting easier. Telling myself 'just 25 minutes' beat procrastination almost every time.",
                    "What didn't: for programming or long essays, 25 minutes was too short. Now I use 50-minute blocks for deep work and normal Pomodoros for revision.",
                ],
            ],
            [
                'author' => 'daniel@uniblog.test',
                'category' => 'Education',
                'title' => 'How Sleep Affects Your Exam Results',
                'days_ago' => 35,
                'paragraphs' => [
                    "All-nighters are a university tradition, but they are one of the worst things you can do before an exam.",
                    "While you sleep, your brain moves what you learned during the day into long-term memory. Skip sleep, and much of that studying is lost.",
                    "Try to get at least seven hours before an exam. You will remember more and think more clearly than if you had spent those hours studying.",
                ],
            ],
            [
                'author' => 'daniel@uniblog.test',
                'category' => 'Education',
                'title' => 'Taking Better Lecture Notes',
                'days_ago' => 51,
                'paragraphs' => [
                    "Writing down every word the lecturer says is not note-taking, it's typing practice.",
                    "Instead, listen first and write the main idea in your own words. Leave space on the page, and after the lecture add questions about anything you didn't understand.",
                    "Review your notes within 24 hours. Even ten minutes of review makes them much more useful when exams come.",
                ],
            ],

            // ---------- Sofia Morales ----------
            [
                'author' => 'sofia@uniblog.test',
                'category' => 'Technology',
                'title' => 'Building a Home Lab on a Student Budget',
                'days_ago' => 9,
                'paragraphs' => [
                    "A home lab is a small computer setup where you can practise networking, servers and self-hosting without breaking anything important.",
                    "Mine is a second-hand mini PC that cost less than a textbook. It runs Linux and a few containers: a file server, a password manager and a small website.",
                    "You learn more from fixing your own broken server at midnight than from any lecture. Start with one service, and add more as you learn.",
                ],
            ],
            [
                'author' => 'sofia@uniblog.test',
                'category' => 'Technology',
                'title' => 'Why Every Engineering Student Should Learn Linux',
                'days_ago' => 23,
                'paragraphs' => [
                    "Most servers, cloud machines and embedded devices run Linux. Sooner or later, every engineer meets a Linux terminal.",
                    "Learning the basics early makes labs and internships much easier: moving around folders, editing files, installing software and reading log files.",
                    "You don't need to switch your whole laptop to Linux. Practise for 15 minutes a day in a virtual machine or WSL, and in a month the terminal will feel normal.",
                ],
            ],
            [
                'author' => 'sofia@uniblog.test',
                'category' => 'Technology',
                'title' => 'Choosing a Laptop for University',
                'days_ago' => 37,
                'paragraphs' => [
                    "Buying a laptop is one of the biggest purchases for a new student. Here is what actually matters.",
                    "Battery life matters more than raw speed, because you will carry it to lectures all day. Get at least 16 GB of memory if you study programming or engineering, and an SSD.",
                    "Check what software your course needs before you buy. Some engineering programs only run on Windows.",
                ],
            ],
            [
                'author' => 'sofia@uniblog.test',
                'category' => 'Programming',
                'title' => 'Getting Started with Arduino',
                'days_ago' => 54,
                'paragraphs' => [
                    "Arduino is a small, cheap board that lets you write code that controls real things: lights, motors and sensors.",
                    "My first project was a plant monitor that turns on a light when the soil is dry. It took one weekend and taught me more about electronics than a whole textbook chapter.",
                    "Buy a starter kit, follow the blinking LED example, and then change it into something of your own.",
                ],
            ],

            // ---------- Liam O'Connor ----------
            [
                'author' => 'liam@uniblog.test',
                'category' => 'University Life',
                'title' => 'Balancing Part-Time Work and Studio Courses',
                'days_ago' => 11,
                'paragraphs' => [
                    "I work 15 hours a week at the campus cafe while taking architecture studio courses. Here is how I keep both under control.",
                    "Time-blocking is everything. Every Sunday I put my shifts, classes and study blocks into one calendar, and I protect the study blocks like real appointments.",
                    "I also told my manager about my exam weeks at the start of the semester. Most employers on campus are used to students and will work around your schedule if you ask early.",
                ],
            ],
            [
                'author' => 'liam@uniblog.test',
                'category' => 'University Life',
                'title' => 'Surviving Your First Week on Campus',
                'days_ago' => 25,
                'paragraphs' => [
                    "Your first week at university is exciting and confusing at the same time. Everyone feels lost, even if they don't show it.",
                    "Walk around the campus before your first lecture so you know where your rooms are. Go to welcome events, even if you go alone. Most of my friends today are people I met in the first week.",
                    "And don't worry if you don't understand everything in the first lectures. Nobody does.",
                ],
            ],
            [
                'author' => 'liam@uniblog.test',
                'category' => 'University Life',
                'title' => 'Cooking Cheap Meals in a Student Kitchen',
                'days_ago' => 40,
                'paragraphs' => [
                    "Eating out every day empties your bank account quickly. Learning to cook a few simple meals is a real life skill.",
                    "Start with five meals you like: pasta, rice and vegetables, eggs, a simple curry and soup. Cook big portions and keep some for the next day.",
                    "Shopping with friends and sharing ingredients makes it even cheaper, and cooking together is a great study break.",
                ],
            ],
            [
                'author' => 'liam@uniblog.test',
                'category' => 'Education',
                'title' => 'Staying Motivated During Long Semesters',
                'days_ago' => 57,
                'paragraphs' => [
                    "Around week eight of every semester, motivation disappears. Assignments pile up and the holidays still feel far away.",
                    "What helps me is breaking big goals into tiny ones. Instead of 'finish the project', my goal for today is 'draw the floor plan for one room'.",
                    "Celebrate small wins, take one full day off each week, and remember why you chose your course in the first place.",
                ],
            ],

            // ---------- Chloe Bennett ----------
            [
                'author' => 'chloe@uniblog.test',
                'category' => 'Programming',
                'title' => 'Clean Python Habits for Data Science Labs',
                'days_ago' => 13,
                'paragraphs' => [
                    "Jupyter notebooks are great for experiments, but they get messy fast. Here are habits that keep my lab work clean.",
                    "Use a virtual environment for every project, so package versions don't clash. Move code you use often into small helper functions in a separate file. And restart the notebook and run everything from the top before you submit.",
                    "These habits take five extra minutes, and they save hours of debugging when a notebook mysteriously stops working.",
                ],
            ],
            [
                'author' => 'chloe@uniblog.test',
                'category' => 'Programming',
                'title' => 'Pandas Basics: Cleaning a Messy Dataset',
                'days_ago' => 27,
                'paragraphs' => [
                    "Real datasets are never clean. Missing values, wrong spellings and duplicate rows are normal.",
                    "With Pandas, start by looking at the data: head(), info() and describe() show you what you are working with. Then remove duplicates, fill or drop missing values, and fix column types.",
                    "Most data science work is cleaning data. Get good at it and every later step becomes easier.",
                ],
            ],
            [
                'author' => 'chloe@uniblog.test',
                'category' => 'Career',
                'title' => 'What a Data Science Internship Taught Me',
                'days_ago' => 42,
                'paragraphs' => [
                    "Last summer I worked as a data science intern. It was very different from my university assignments.",
                    "The data was much messier, and the hardest part wasn't the code. It was explaining my results to people who don't know statistics. Simple charts and clear sentences mattered more than complex models.",
                    "If you get an internship, ask questions every day. Nobody expects an intern to know everything.",
                ],
            ],
            [
                'author' => 'chloe@uniblog.test',
                'category' => 'Education',
                'title' => 'Free Online Courses That Helped Me Learn Statistics',
                'days_ago' => 60,
                'paragraphs' => [
                    "Statistics was my hardest subject in first year. Lectures moved fast, and I often felt lost.",
                    "Free online courses and video lessons saved me. Watching a topic explained in a different way, at my own speed, made things finally click.",
                    "Use them next to your lectures, not instead of them. When one explanation doesn't work for you, another one often will.",
                ],
            ],
        ];
    }
}
