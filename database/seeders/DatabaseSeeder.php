<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [];
        foreach ($this->majors() as $m) {
            $majors[$m['code']] = Major::firstOrCreate(['code' => $m['code']], ['name' => $m['name']]);
        }

        // Remove courses that earlier versions of this seeder created and later dropped.
        Course::whereIn('code', ['COURSE1', 'COURSE2', 'COURSE3', 'IS-PROG'])->delete();

        foreach ($this->courses() as $c) {
            $course = Course::firstOrCreate(
                ['major_id' => $majors[$c['major']]->id, 'code' => $c['code'], 'created_by' => null],
                [
                    'title' => $c['title'],
                    'sks' => $c['sks'],
                    'semester' => $c['semester'],
                    'icon_text' => $c['icon_text'],
                    'accent_color' => $c['accent_color'],
                ]
            );

            foreach ($c['modules'] as $index => $m) {
                $module = Module::firstOrCreate(
                    ['course_id' => $course->id, 'order_number' => $index + 1, 'created_by' => null], // order = position in the list
                    [
                        'title' => $m['title'],
                        'subtitle' => $m['subtitle'],
                        'read_time_minutes' => $m['read_time_minutes'],
                        'key_idea' => $m['key_idea'],
                        'content_html' => $m['content_html'],
                    ]
                );

                foreach ($m['flashcards'] as [$question, $answer, $hint]) {
                    Flashcard::firstOrCreate(
                        ['module_id' => $module->id, 'question' => $question, 'created_by' => null],
                        ['answer' => $answer, 'hint' => $hint]
                    );
                }
            }
        }
    }

   
    private function majors(): array
    {
        return [
            ['code' => 'CS', 'name' => 'Computer Science'],
            ['code' => 'IS', 'name' => 'Information Systems'],
        ];
    }

    private function courses(): array
    {
        return [
            [
                'major' => 'CS', 'code' => 'CS-OOP', 'title' => 'Object Oriented Programming',
                'sks' => 2, 'semester' => 2, 'icon_text' => 'OO', 'accent_color' => 'purple',
                'modules' => [
                    [
                        'title' => 'Classes and objects', 'subtitle' => 'Blueprints and the things built from them', 'read_time_minutes' => 5,
                        'key_idea' => 'A class defines the shape; an object is one concrete instance of it.',
                        'content_html' => '<p>A class bundles data (fields) and behaviour (methods) in one unit. An object is an instance created from a class, with its own copy of the fields.</p><h2>Constructors</h2><p>A constructor runs when an object is created and puts it into a valid starting state.</p><h2>Encapsulation</h2><ul><li>Keep fields private.</li><li>Expose behaviour through public methods.</li><li>That way the class controls how its data can change.</li></ul>',
                        'flashcards' => [
                            ['What is the difference between a class and an object?', 'A class is a blueprint that defines fields and methods; an object is a concrete instance of that class.', 'Blueprint versus house'],
                            ['What does a constructor do?', 'It runs when an object is created and initialises it into a valid starting state.', null],
                            ['Why make fields private?', 'Encapsulation: the class controls how its data is read and changed, which keeps objects in a valid state.', null],
                        ],
                    ],
                    [
                        'title' => 'Inheritance and polymorphism', 'subtitle' => 'Reuse and substitute', 'read_time_minutes' => 5,
                        'key_idea' => 'A subclass is-a superclass, so code written for the parent works with any child.',
                        'content_html' => '<p>Inheritance lets a subclass reuse the fields and methods of a superclass and add or override behaviour.</p><h2>Polymorphism</h2><p>Code that depends on the superclass type can work with any subclass, and each subclass supplies its own version of an overridden method.</p><h2>Abstract classes and interfaces</h2><ul><li>An abstract class cannot be instantiated and may leave methods unimplemented.</li><li>An interface describes what a type can do, without saying how.</li></ul>',
                        'flashcards' => [
                            ['What is method overriding?', 'A subclass provides its own implementation of a method already defined in its superclass.', null],
                            ['What does polymorphism allow?', 'Treating objects of different subclasses through their common superclass or interface, while each runs its own version of a method.', null],
                            ['Can you create an object of an abstract class directly?', 'No. You create objects of a concrete subclass that implements the missing methods.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-DS', 'title' => 'Data Structures',
                'sks' => 4, 'semester' => 3, 'icon_text' => 'DS', 'accent_color' => 'indigo',
                'modules' => [
                    [
                        'title' => 'Linked lists versus arrays', 'subtitle' => 'Where each one wins', 'read_time_minutes' => 5,
                        'key_idea' => 'Arrays give fast access by index; linked lists give fast insertion once you hold a node.',
                        'content_html' => '<p>An array stores elements side by side in memory, so reaching element i takes constant time. Inserting in the middle means shifting everything after it.</p><p>A linked list stores each element in a node that points to the next one. Inserting after a node you already have is constant time, but reaching element i means walking from the head.</p><h2>Rule of thumb</h2><ul><li>Many reads by position: use an array.</li><li>Many insertions and deletions at known positions: consider a linked list.</li></ul>',
                        'flashcards' => [
                            ['Time to access element i of an array?', 'O(1), because its address is computed directly from the index.', null],
                            ['Time to access element i of a singly linked list?', 'O(n), because you must walk from the head node by node.', 'Follow the pointers'],
                            ['Time to insert after a node you already hold, in a singly linked list?', 'O(1): only a couple of pointers change.', null],
                        ],
                    ],
                    [
                        'title' => 'Stacks and queues', 'subtitle' => 'Last in first out, first in first out', 'read_time_minutes' => 4,
                        'key_idea' => 'A stack removes the newest item; a queue removes the oldest.',
                        'content_html' => '<p>A stack follows LIFO: push adds to the top and pop removes from the top. Function calls and undo history are typical uses.</p><p>A queue follows FIFO: enqueue adds at the back and dequeue removes from the front. Print jobs and breadth-first search use queues.</p>',
                        'flashcards' => [
                            ['What order does a stack follow?', 'LIFO: the last item pushed is the first one popped.', null],
                            ['What order does a queue follow?', 'FIFO: the first item enqueued is the first one dequeued.', null],
                            ['Which structure does the call stack of a program behave like?', 'A stack: the most recent function call finishes first.', null],
                        ],
                    ],
                    [
                        'title' => 'Trees and binary search', 'subtitle' => 'Ordered data with fast lookup', 'read_time_minutes' => 6,
                        'key_idea' => 'In a binary search tree, everything left of a node is smaller and everything right is larger.',
                        'content_html' => '<p>A binary search tree keeps its keys ordered: for every node, keys in the left subtree are smaller and keys in the right subtree are larger.</p><p>Search, insert and delete take time proportional to the tree height. A balanced tree has height about log n, but inserting sorted data into a plain tree can produce a chain with height n.</p><h2>Traversals</h2><ul><li>In-order visits keys in sorted order.</li><li>Pre-order visits a node before its children.</li><li>Post-order visits a node after its children.</li></ul>',
                        'flashcards' => [
                            ['Which traversal of a binary search tree visits keys in sorted order?', 'In-order: left subtree, node, right subtree.', null],
                            ['Average search time in a balanced binary search tree?', 'O(log n), because each step discards about half of the remaining nodes.', null],
                            ['What is the worst-case shape of a plain binary search tree?', 'A chain, for example after inserting already sorted keys, which gives O(n) operations.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-DBT', 'title' => 'Database Technology',
                'sks' => 3, 'semester' => 3, 'icon_text' => 'DB', 'accent_color' => 'blue',
                'modules' => [
                    [
                        'title' => 'Relational model and keys', 'subtitle' => 'Tables, rows and the keys that link them', 'read_time_minutes' => 5,
                        'key_idea' => 'A primary key identifies a row; a foreign key points to a row in another table.',
                        'content_html' => '<p>A relational database stores data in tables. Each row is one record and each column is one attribute.</p><ul><li>A primary key uniquely identifies each row.</li><li>A foreign key refers to the primary key of another table and links records together.</li></ul><p>The database can reject rows whose foreign key points to nothing. This rule is called referential integrity.</p>',
                        'flashcards' => [
                            ['What does a primary key guarantee?', 'Each row can be identified uniquely: no two rows share the same key value and it is never empty.', null],
                            ['What is a foreign key?', 'A column that refers to the primary key of another table, linking records between the two tables.', null],
                            ['What is referential integrity?', 'The rule that a foreign key value must match an existing row in the referenced table.', null],
                        ],
                    ],
                    [
                        'title' => 'SQL joins', 'subtitle' => 'Combining rows from two tables', 'read_time_minutes' => 5,
                        'key_idea' => 'INNER JOIN keeps only matching rows; LEFT JOIN keeps every row from the left table.',
                        'content_html' => '<p>A join combines rows from two tables using a condition, usually primary key equals foreign key.</p><ul><li><strong>INNER JOIN</strong> returns only rows that have a match in both tables.</li><li><strong>LEFT JOIN</strong> returns every row of the left table, with NULL where the right table has no match.</li></ul><p><code>SELECT s.name, c.title FROM students s INNER JOIN enrollments e ON e.student_id = s.id INNER JOIN courses c ON c.id = e.course_id;</code></p>',
                        'flashcards' => [
                            ['What does INNER JOIN return?', 'Only the rows that have a matching row in both tables.', null],
                            ['What does LEFT JOIN return?', 'All rows of the left table, with NULL in the columns of the right table where there is no match.', null],
                            ['Which clause states the join condition?', 'ON, for example ON e.student_id = s.id.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-MIS', 'title' => 'Management Information Systems',
                'sks' => 4, 'semester' => 2, 'icon_text' => 'MI', 'accent_color' => 'amber',
                'modules' => [
                    [
                        'title' => 'What an information system is', 'subtitle' => 'People, process and technology', 'read_time_minutes' => 5,
                        'key_idea' => 'An information system turns data into information that supports decisions.',
                        'content_html' => '<p>An information system combines hardware, software, data, people and procedures to collect, store, process and share information.</p><p>Data are raw facts. Information is data processed into something that helps a person decide.</p><h2>Common types</h2><ul><li>Transaction processing systems record day-to-day operations.</li><li>Management information systems summarise operations for managers.</li><li>Decision support systems help analyse choices.</li></ul>',
                        'flashcards' => [
                            ['What is the difference between data and information?', 'Data are raw facts; information is data processed into a form that is useful for a decision.', null],
                            ['Which components make up an information system?', 'Hardware, software, data, people and procedures.', null],
                            ['What does a transaction processing system do?', 'It records the day-to-day operations of an organisation, such as sales or payments.', null],
                        ],
                    ],
                    [
                        'title' => 'Systems and business strategy', 'subtitle' => 'Why organisations invest in IS', 'read_time_minutes' => 5,
                        'key_idea' => 'Information systems matter when they improve operations, support decisions or create an advantage.',
                        'content_html' => '<p>Organisations invest in information systems to run operations more efficiently, to decide with better information and to offer products or services competitors cannot easily match.</p><ul><li>Operational efficiency: automate routine work and cut errors.</li><li>Decision support: give managers timely, accurate reports.</li><li>Competitive advantage: differentiate through faster service or better data.</li></ul>',
                        'flashcards' => [
                            ['Name three reasons organisations invest in information systems.', 'To improve operational efficiency, to support better decisions and to gain a competitive advantage.', null],
                            ['How does a management information system support managers?', 'It summarises operational data into regular reports that managers use to monitor and decide.', null],
                            ['Does a new system always create an advantage?', 'No. It only helps if it improves operations or decisions in a way that matters to the organisation.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-SAD', 'title' => 'Information Systems Analysis and Design',
                'sks' => 6, 'semester' => 3, 'icon_text' => 'SA', 'accent_color' => 'orange',
                'modules' => [
                    [
                        'title' => 'The system development life cycle', 'subtitle' => 'From problem to running system', 'read_time_minutes' => 5,
                        'key_idea' => 'Building a system moves through planning, analysis, design, implementation and maintenance.',
                        'content_html' => '<p>The system development life cycle describes the stages a system goes through.</p><ul><li>Planning: decide whether the project is worth doing.</li><li>Analysis: find out what users need.</li><li>Design: decide how the system will work.</li><li>Implementation: build, test and deploy it.</li><li>Maintenance: fix and improve it after launch.</li></ul><p>A waterfall approach does these in order. Agile approaches repeat them in short cycles.</p>',
                        'flashcards' => [
                            ['List the stages of the system development life cycle.', 'Planning, analysis, design, implementation and maintenance.', null],
                            ['What happens in the analysis stage?', 'The team finds out what users and the business need the system to do.', null],
                            ['How does agile differ from waterfall?', 'Agile repeats the stages in short cycles with frequent feedback; waterfall completes each stage once, in order.', null],
                        ],
                    ],
                    [
                        'title' => 'Modelling requirements', 'subtitle' => 'Use cases and data flow', 'read_time_minutes' => 5,
                        'key_idea' => 'A use case shows what a user wants to achieve; a data flow diagram shows how data moves.',
                        'content_html' => '<p>Analysts turn requirements into diagrams everyone can discuss.</p><ul><li>A use case diagram shows actors and the goals they want to achieve with the system.</li><li>A data flow diagram shows processes, data stores, external entities and the data moving between them.</li><li>An entity relationship diagram shows the data to be stored and how it relates.</li></ul>',
                        'flashcards' => [
                            ['What does a use case diagram show?', 'The actors who use the system and the goals they want to achieve with it.', null],
                            ['What are the main elements of a data flow diagram?', 'Processes, data stores, external entities and the data flows between them.', null],
                            ['What does an entity relationship diagram model?', 'The data to be stored, as entities with attributes, and the relationships between them.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-SE', 'title' => 'Software Engineering',
                'sks' => 4, 'semester' => 4, 'icon_text' => 'SE', 'accent_color' => 'green',
                'modules' => [
                    [
                        'title' => 'Software process models', 'subtitle' => 'Waterfall, iterative and agile', 'read_time_minutes' => 5,
                        'key_idea' => 'Process models differ in how early and how often you get feedback.',
                        'content_html' => '<p>A software process model organises the work of building software.</p><ul><li>Waterfall completes requirements, design, implementation, testing and maintenance in order.</li><li>Iterative models repeat the cycle and refine the product each round.</li><li>Agile methods such as Scrum deliver small increments in short sprints and adapt to changing requirements.</li></ul><p>Waterfall suits stable, well-understood requirements. Agile suits requirements that are expected to change.</p>',
                        'flashcards' => [
                            ['What is the main weakness of waterfall?', 'Feedback arrives late: problems with requirements often show up only after implementation.', null],
                            ['What is a sprint in Scrum?', 'A short, fixed-length iteration, often one to four weeks, that ends with a usable increment.', null],
                            ['When does waterfall fit well?', 'When requirements are stable and well understood from the start.', null],
                        ],
                    ],
                    [
                        'title' => 'Software testing levels', 'subtitle' => 'From a single function to the whole system', 'read_time_minutes' => 5,
                        'key_idea' => 'Unit tests check pieces, integration tests check connections, system tests check the whole.',
                        'content_html' => '<p>Testing happens at several levels.</p><ul><li>Unit tests check a single function or class in isolation.</li><li>Integration tests check that modules work together.</li><li>System tests check the complete application against its requirements.</li><li>Acceptance tests let users or the client confirm it does what they need.</li></ul>',
                        'flashcards' => [
                            ['What does a unit test check?', 'A single function or class in isolation.', null],
                            ['What do integration tests find that unit tests miss?', 'Problems in how modules interact, such as mismatched interfaces or data formats.', null],
                            ['Who usually performs acceptance testing?', 'Users or the client, to confirm the system meets their needs.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-OS', 'title' => 'Operating System',
                'sks' => 2, 'semester' => 4, 'icon_text' => 'OS', 'accent_color' => 'amber',
                'modules' => [
                    [
                        'title' => 'Processes and threads', 'subtitle' => 'Running programs and their flows of execution', 'read_time_minutes' => 5,
                        'key_idea' => 'A process owns resources; threads are separate flows of execution inside it.',
                        'content_html' => '<p>A process is a running program with its own address space and resources. A thread is a unit of execution inside a process, and the threads of one process share its memory.</p><p>Threads are cheaper to create and switch than processes, but sharing memory means they can interfere with each other if access is not coordinated.</p>',
                        'flashcards' => [
                            ['What is the difference between a process and a thread?', 'A process is a running program with its own memory; a thread is a flow of execution inside a process that shares that memory with the other threads.', null],
                            ['Why are threads cheaper than processes?', 'They share the memory and resources of their process, so creating and switching between them takes less work.', null],
                            ['What risk comes from threads sharing memory?', 'Race conditions, when threads change the same data at the same time without coordination.', null],
                        ],
                    ],
                    [
                        'title' => 'CPU scheduling', 'subtitle' => 'Deciding who runs next', 'read_time_minutes' => 5,
                        'key_idea' => 'The scheduler decides which ready process gets the CPU next.',
                        'content_html' => '<p>The scheduler picks which ready process runs next on the CPU.</p><ul><li>First-come first-served runs processes in arrival order. It is simple, but a long job can delay short ones.</li><li>Shortest job first minimises average waiting time but needs to know run times in advance.</li><li>Round robin gives each process a small time slice in turn, which suits interactive systems.</li></ul>',
                        'flashcards' => [
                            ['How does round robin schedule processes?', 'Each process gets a fixed time slice in turn, then goes to the back of the queue.', null],
                            ['What is the problem with first-come first-served?', 'A long job at the front makes every short job behind it wait, which is called the convoy effect.', null],
                            ['Which scheduling policy gives the lowest average waiting time?', 'Shortest job first, though it requires knowing how long each job will run.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-CN', 'title' => 'Computer Networks',
                'sks' => 3, 'semester' => 4, 'icon_text' => 'CN', 'accent_color' => 'blue',
                'modules' => [
                    [
                        'title' => 'Layers and protocols', 'subtitle' => 'Each layer does one job', 'read_time_minutes' => 5,
                        'key_idea' => 'Each layer does one job and relies on the layer below it.',
                        'content_html' => '<p>Network software is organised in layers so each can change without breaking the others.</p><ul><li>The application layer holds protocols such as HTTP and DNS.</li><li>The transport layer moves data between processes: TCP is reliable and ordered, UDP is faster but makes no guarantees.</li><li>The network layer routes packets between networks using IP addresses.</li><li>The link layer moves frames across a single network.</li></ul>',
                        'flashcards' => [
                            ['What is the difference between TCP and UDP?', 'TCP gives reliable, ordered delivery; UDP is connectionless and faster but offers no delivery guarantees.', null],
                            ['Which layer routes packets between networks?', 'The network layer, using IP addresses.', null],
                            ['What does DNS do?', 'It translates domain names into IP addresses.', null],
                        ],
                    ],
                    [
                        'title' => 'IP addressing and subnets', 'subtitle' => 'Network part and host part', 'read_time_minutes' => 5,
                        'key_idea' => 'A subnet mask splits an IP address into a network part and a host part.',
                        'content_html' => '<p>An IPv4 address has 32 bits, usually written as four numbers from 0 to 255. A subnet mask marks which bits identify the network and which identify the host.</p><p>In CIDR notation, 192.168.1.0/24 means the first 24 bits are the network, which leaves 8 bits for hosts: 256 addresses, of which 254 can be assigned to devices.</p>',
                        'flashcards' => [
                            ['How many bits is an IPv4 address?', '32 bits.', null],
                            ['What does /24 mean in 192.168.1.0/24?', 'The first 24 bits identify the network; the remaining 8 bits identify hosts.', null],
                            ['How many usable host addresses are in a /24 network?', '254: 256 addresses minus the network address and the broadcast address.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-DBS', 'title' => 'Introduction to Database Systems',
                'sks' => 4, 'semester' => 2, 'icon_text' => 'DS', 'accent_color' => 'blue',
                'modules' => [
                    [
                        'title' => 'Entities and the ER diagram', 'subtitle' => 'Model first, tables second', 'read_time_minutes' => 5,
                        'key_idea' => 'Model the entities and relationships first; the tables come from the model.',
                        'content_html' => '<p>Before creating tables, analysts model the data. An entity is something the organisation keeps records about, such as a customer or an order. Attributes describe an entity, and relationships link entities.</p><ul><li>One-to-one, one-to-many and many-to-many describe how many records can relate.</li><li>A many-to-many relationship becomes its own table in the database.</li></ul>',
                        'flashcards' => [
                            ['What is an entity in an ER diagram?', 'Something the organisation keeps records about, such as a customer or an order.', null],
                            ['How is a many-to-many relationship implemented in tables?', 'With a separate linking table holding the keys of both sides.', null],
                            ['What is an attribute?', 'A property that describes an entity, such as a customer name.', null],
                        ],
                    ],
                    [
                        'title' => 'Basic SQL queries', 'subtitle' => 'Asking for the data you want', 'read_time_minutes' => 5,
                        'key_idea' => 'SELECT chooses columns, WHERE filters rows, ORDER BY sorts the result.',
                        'content_html' => '<p>SQL describes what data you want, not how to fetch it.</p><ul><li>SELECT chooses the columns.</li><li>FROM names the table.</li><li>WHERE filters rows.</li><li>ORDER BY sorts the result.</li></ul><p><code>SELECT name, city FROM customers WHERE city = \'Jakarta\' ORDER BY name;</code></p>',
                        'flashcards' => [
                            ['Which clause filters rows in a SQL query?', 'WHERE.', null],
                            ['What does ORDER BY do?', 'It sorts the rows of the result by one or more columns.', null],
                            ['What does GROUP BY with COUNT give you?', 'One row per group, with the number of rows in each group.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-ES', 'title' => 'Enterprise System',
                'sks' => 4, 'semester' => 3, 'icon_text' => 'ES', 'accent_color' => 'green',
                'modules' => [
                    [
                        'title' => 'What an ERP system integrates', 'subtitle' => 'One shared database for the whole organisation', 'read_time_minutes' => 5,
                        'key_idea' => 'An ERP system keeps the whole organisation working from one shared database.',
                        'content_html' => '<p>An enterprise resource planning (ERP) system integrates core business functions such as finance, sales, procurement, inventory and human resources on one shared database.</p><p>Because every module reads and writes the same data, a sales order can update inventory and finance without anyone entering it twice.</p><h2>Benefits and costs</h2><ul><li>Benefits: consistent data, fewer manual steps and a company-wide view.</li><li>Costs: expensive implementation, and staff must adapt their processes to the system.</li></ul>',
                        'flashcards' => [
                            ['What does ERP stand for?', 'Enterprise resource planning.', null],
                            ['What is the main idea behind an ERP system?', 'Integrating the main business functions on one shared database, so data is entered once and stays consistent everywhere.', null],
                            ['Name one common difficulty of ERP implementation.', 'High cost and the need for people and processes to adapt to the system.', null],
                        ],
                    ],
                    [
                        'title' => 'Procure to pay and order to cash', 'subtitle' => 'Two end-to-end business processes', 'read_time_minutes' => 5,
                        'key_idea' => 'Procure to pay covers buying; order to cash covers selling.',
                        'content_html' => '<p>ERP modules support end-to-end business processes.</p><ul><li>Procure to pay: purchase request, purchase order, goods receipt, supplier invoice and payment.</li><li>Order to cash: customer order, delivery, invoice and receiving payment.</li></ul><p>Each step creates a document that the next step checks against, which is how the system keeps purchasing, stock and finance in step.</p>',
                        'flashcards' => [
                            ['What does procure to pay cover?', 'Buying: purchase request, purchase order, goods receipt, supplier invoice and payment.', null],
                            ['What does order to cash cover?', 'Selling: customer order, delivery, invoice and receipt of payment.', null],
                            ['Why does each step in these processes create a document?', 'So the next step can check against it, which keeps purchasing, stock and finance consistent.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-UX', 'title' => 'User Experience',
                'sks' => 6, 'semester' => 3, 'icon_text' => 'UX', 'accent_color' => 'purple',
                'modules' => [
                    [
                        'title' => 'User-centred design', 'subtitle' => 'Start from what users need', 'read_time_minutes' => 5,
                        'key_idea' => 'Design starts from what users need, and is checked with real users.',
                        'content_html' => '<p>User experience design puts the needs of users first. The work repeats a loop: understand users, design, test with users and refine.</p><h2>Understanding users</h2><ul><li>Interviews and observation show what users do and why.</li><li>Personas summarise typical users.</li><li>User journeys show the steps a person takes to reach a goal.</li></ul>',
                        'flashcards' => [
                            ['What is a persona?', 'A fictional but research-based profile of a typical user, used to guide design decisions.', null],
                            ['Why test designs with real users?', 'People often behave differently from what designers expect, so testing reveals problems early.', null],
                            ['What does a user journey show?', 'The steps a person goes through to reach a goal, including their thoughts and pain points.', null],
                        ],
                    ],
                    [
                        'title' => 'Usability heuristics', 'subtitle' => 'Rules of thumb for judging an interface', 'read_time_minutes' => 5,
                        'key_idea' => 'Good interfaces show status, prevent errors and let users stay in control.',
                        'content_html' => '<p>Nielsen heuristics are common rules of thumb for judging interfaces.</p><ul><li>Visibility of system status: tell users what is happening.</li><li>Match between the system and the real world: use words users know.</li><li>User control and freedom: offer undo and a clear way out.</li><li>Error prevention: stop mistakes before they happen.</li><li>Consistency: similar things should look and work alike.</li></ul>',
                        'flashcards' => [
                            ['What does visibility of system status mean?', 'The interface tells users what is happening, for example with progress indicators or confirmations.', null],
                            ['Which heuristic does an undo button support?', 'User control and freedom.', null],
                            ['What is a heuristic evaluation?', 'An expert review of an interface against a list of usability principles.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-DM', 'title' => 'Data Modelling',
                'sks' => 4, 'semester' => 4, 'icon_text' => 'DM', 'accent_color' => 'indigo',
                'modules' => [
                    [
                        'title' => 'Normalisation', 'subtitle' => 'Storing each fact once', 'read_time_minutes' => 6,
                        'key_idea' => 'Normalisation removes redundancy so each fact is stored once.',
                        'content_html' => '<p>Normalisation organises tables so that each fact is stored in only one place, which avoids update anomalies.</p><ul><li>First normal form: every column holds a single value and there are no repeating groups.</li><li>Second normal form: every non-key column depends on the whole primary key.</li><li>Third normal form: non-key columns depend only on the key, not on other non-key columns.</li></ul>',
                        'flashcards' => [
                            ['What is the goal of normalisation?', 'To remove redundancy so each fact is stored once, which prevents update anomalies.', null],
                            ['What does first normal form require?', 'Every column holds a single value and there are no repeating groups.', null],
                            ['What does third normal form remove?', 'Dependencies between non-key columns, so that non-key columns depend only on the key.', null],
                        ],
                    ],
                    [
                        'title' => 'Cardinality and relationships', 'subtitle' => 'How many on each side', 'read_time_minutes' => 5,
                        'key_idea' => 'Cardinality says how many records on one side can relate to the other.',
                        'content_html' => '<p>Cardinality describes how many instances of one entity can relate to instances of another.</p><ul><li>One department has many employees and each employee belongs to one department: one-to-many.</li><li>A student takes many courses and a course has many students: many-to-many, which needs a linking table.</li></ul><p>The foreign key of a one-to-many relationship sits on the many side.</p>',
                        'flashcards' => [
                            ['Where does the foreign key go in a one-to-many relationship?', 'On the many side, pointing to the primary key of the one side.', null],
                            ['Give an example of a many-to-many relationship.', 'Students and courses: a student takes many courses and a course has many students.', null],
                            ['Why does a many-to-many relationship need a linking table?', 'A single foreign key column cannot hold many values, so the pairs are stored as rows in a separate table.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'IS', 'code' => 'IS-PM', 'title' => 'Information Systems Project Management',
                'sks' => 4, 'semester' => 4, 'icon_text' => 'PM', 'accent_color' => 'orange',
                'modules' => [
                    [
                        'title' => 'Scope, time and cost', 'subtitle' => 'The triple constraint', 'read_time_minutes' => 5,
                        'key_idea' => 'Changing one of scope, time or cost usually forces a change in the others.',
                        'content_html' => '<p>A project is a temporary effort with a defined goal. Project managers balance three linked constraints.</p><ul><li>Scope: what the project will deliver.</li><li>Time: when it must be finished.</li><li>Cost: the budget available.</li></ul><p>Adding scope without adding time or budget puts quality at risk. This is often called the triple constraint.</p>',
                        'flashcards' => [
                            ['What are the three constraints of the triple constraint?', 'Scope, time and cost.', null],
                            ['What happens if scope grows but time and budget stay the same?', 'Quality or the schedule is put at risk.', null],
                            ['What is scope creep?', 'Uncontrolled growth of what the project is expected to deliver, without matching changes in time or budget.', null],
                        ],
                    ],
                    [
                        'title' => 'Planning with a WBS and the critical path', 'subtitle' => 'Breaking work down and finding what drives the deadline', 'read_time_minutes' => 6,
                        'key_idea' => 'The critical path is the longest chain of dependent tasks, and it sets the minimum project duration.',
                        'content_html' => '<p>A work breakdown structure (WBS) splits the project into smaller deliverables and tasks that can be estimated and assigned.</p><p>Once task durations and dependencies are known, the critical path is the longest chain of dependent tasks. A delay to any task on it delays the whole project, while tasks off the path have slack.</p>',
                        'flashcards' => [
                            ['What is a work breakdown structure?', 'A breakdown of the project into smaller deliverables and tasks that can be estimated and assigned.', null],
                            ['What is the critical path?', 'The longest chain of dependent tasks, which determines the shortest possible project duration.', null],
                            ['What is slack?', 'The time a task can be delayed without delaying the whole project.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-AI', 'title' => 'Artificial Intelligence',
                'sks' => 4, 'semester' => 5, 'icon_text' => 'AI', 'accent_color' => 'purple',
                'modules' => [
                    [
                        'title' => 'Search and problem solving', 'subtitle' => 'Finding a path to a goal', 'read_time_minutes' => 6,
                        'key_idea' => 'Uninformed search explores blindly; informed search uses a heuristic to head toward the goal.',
                        'content_html' => '<p>Many AI problems can be framed as finding a path from a start state to a goal state.</p><ul><li>Breadth-first search expands the shallowest nodes first and finds the shortest path when every step costs the same.</li><li>Depth-first search follows one branch as deep as possible and uses little memory, but may not find the shortest path.</li><li>A* search uses a heuristic estimate of the remaining cost and expands the most promising node first.</li></ul><p>A* finds an optimal path when its heuristic never overestimates the true cost.</p>',
                        'flashcards' => [
                            ['When does breadth-first search find the shortest path?', 'When every step has the same cost.', null],
                            ['What does A* use to decide which node to expand next?', 'The cost so far plus a heuristic estimate of the remaining cost to the goal.', null],
                            ['When is an A* heuristic called admissible?', 'When it never overestimates the true remaining cost, which keeps the result optimal.', null],
                        ],
                    ],
                    [
                        'title' => 'Machine learning basics', 'subtitle' => 'Learning from data instead of fixed rules', 'read_time_minutes' => 6,
                        'key_idea' => 'Supervised learning learns from labelled examples; unsupervised learning finds structure without labels.',
                        'content_html' => '<p>Machine learning lets a program improve from data instead of fixed rules.</p><ul><li>Supervised learning trains on labelled examples, for classification (a category) or regression (a number).</li><li>Unsupervised learning finds structure in unlabelled data, for example clustering.</li></ul><h2>Overfitting</h2><p>A model that memorises the training data performs well on it but poorly on new data. Evaluating on data held out from training reveals this.</p>',
                        'flashcards' => [
                            ['What is the difference between supervised and unsupervised learning?', 'Supervised learning uses labelled examples; unsupervised learning looks for structure in data without labels.', null],
                            ['What is overfitting?', 'When a model fits the training data too closely and performs poorly on new data.', null],
                            ['Why keep a separate test set?', 'To measure how well the model works on data it has not seen during training.', null],
                        ],
                    ],
                ],
            ],

            [
                'major' => 'CS', 'code' => 'CS-CT', 'title' => 'Compilation Techniques',
                'sks' => 4, 'semester' => 5, 'icon_text' => 'CT', 'accent_color' => 'orange',
                'modules' => [
                    [
                        'title' => 'Lexical analysis and parsing', 'subtitle' => 'From characters to a parse tree', 'read_time_minutes' => 6,
                        'key_idea' => 'The lexer turns characters into tokens; the parser turns tokens into a tree.',
                        'content_html' => '<p>A compiler translates source code in phases.</p><ul><li>Lexical analysis groups characters into tokens such as identifiers, numbers and operators.</li><li>Parsing checks that the tokens follow the grammar of the language and builds a parse tree.</li></ul><p>Grammars are usually written as context-free grammars, and regular expressions describe the tokens.</p>',
                        'flashcards' => [
                            ['What does the lexical analyser produce?', 'A stream of tokens, such as identifiers, numbers and operators.', null],
                            ['What does the parser check?', 'That the tokens follow the grammar of the language; it also builds a parse tree.', null],
                            ['What notation usually describes tokens?', 'Regular expressions.', null],
                        ],
                    ],
                    [
                        'title' => 'From syntax tree to machine code', 'subtitle' => 'Meaning, optimisation and code generation', 'read_time_minutes' => 6,
                        'key_idea' => 'After parsing, the compiler checks meaning, optimises and generates code.',
                        'content_html' => '<p>After parsing, later phases work on the tree.</p><ul><li>Semantic analysis checks meaning, for example that variables are declared and types match.</li><li>Intermediate code generation produces a simple, machine-independent form.</li><li>Optimisation improves that code without changing what it does.</li><li>Code generation produces instructions for the target machine.</li></ul>',
                        'flashcards' => [
                            ['What does semantic analysis check?', 'Meaning rules, such as that variables are declared before use and that types match.', null],
                            ['Why use an intermediate representation?', 'It keeps the middle of the compiler independent of both the source language and the target machine.', null],
                            ['What must optimisation never change?', 'The observable behaviour of the program.', null],
                        ],
                    ],
                ],
            ],

            // To add a course, copy one block above, paste it here, and change the text.
        ];
    }
}
