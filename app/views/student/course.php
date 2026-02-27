<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($course['title']) ?> - Course Details
    </title>
    <link rel="stylesheet" href="/css/main.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-6 py-4">
            <a href="/student/dashboard" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                        clip-rule="evenodd" />
                </svg>
                Back to Dashboard
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6 max-w-4xl">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="p-8 w-full">
                    <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold mb-1">Course Details</div>
                    <h1 class="block mt-1 text-3xl leading-tight font-bold text-gray-900 mb-6">
                        <?= htmlspecialchars($course['title']) ?>
                    </h1>

                    <div class="prose max-w-none text-gray-600 mb-8">
                        <p>
                            <?= nl2br(htmlspecialchars($course['description'] ?? 'No description provided for this course.')) ?>
                        </p>
                    </div>

                    <div
                        class="border-t border-gray-200 pt-6 mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-gray-500 text-sm">
                            Added on:
                            <?= isset($course['created_at']) ? date('M d, Y', strtotime($course['created_at'])) : 'Recently' ?>
                        </div>

                        <?php if ($is_enrolled): ?>
                            <div
                                class="flex items-center bg-green-50 text-green-700 px-6 py-3 rounded-lg border border-green-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>You are enrolled in this course</span>
                            </div>
                        <?php else: ?>
                            <!-- Using a simple link for enrollment usually works if the controller handles it safely, 
                                 but a form is better practice for actions. Assuming GET link works based on controller structure. -->
                            <!-- If strictly POST, change to form. The controller redirect suggests it's an action. -->
                            <a href="/student/enroll/<?= $course['id'] ?>"
                                class="block w-full sm:w-auto text-center bg-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md transform hover:-translate-y-0.5">
                                Enroll Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>