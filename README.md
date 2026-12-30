# CalMathics AI

### AI-Powered, Curriculum-Aligned Scientific Calculator Education

**Learn Smarter, Not Harder.**

[Live Website](https://www.calmathics.com/) · [GitHub Repository](https://github.com/akpabilmichael/calmathics-ai)

---

## Overview

CalMathics AI is an AI-powered educational platform developed to improve how students learn and use scientific calculators in Mathematics.

Developed in Ghana, the platform focuses on helping students understand scientific calculator functions and apply them correctly to mathematical problems within the Ghanaian Mathematics curriculum.

Rather than serving as a general-purpose Mathematics tutor, CalMathics AI addresses a specific gap in Mathematics education: the limited understanding and effective use of scientific calculators among students.

It combines artificial intelligence, curriculum-specific learning resources and interactive calculator games to make scientific calculator education more practical, accessible and engaging.

CalMathics AI is part of the wider CalMathics educational technology ecosystem.

## Platform Preview

### CalMathics AI Tutor

![CalMathics AI Tutor](docs/images/ai-tutor.png)

### Interactive Calculator Games

![CalMathics Calculator Games](docs/images/calculator-games.png)

## The Problem

Scientific calculators are important tools in Mathematics education, particularly at the senior high school level. However, owning a scientific calculator does not necessarily mean a student knows how to use it effectively.

Many students struggle to identify the appropriate calculator functions, understand their applications and use them correctly when solving curriculum-based mathematical problems.

This creates a gap between access to scientific calculators and the ability to use them confidently and effectively.

CalMathics addresses this gap through structured calculator education, practical learning resources and technology-supported instruction.

## Key Features

### 1. AI Scientific Calculator Tutor

An AI-powered learning assistant that helps students understand scientific calculator functions and apply appropriate calculator techniques to mathematical problems.

The tutor uses curriculum-specific educational resources to support relevant explanations and practical learning.

### 2. Curriculum-Aligned Calculator Education

Learning support is connected to the Ghanaian Mathematics curriculum, with emphasis on scientific calculator operations and techniques relevant to students' mathematical studies.

### 3. Interactive Calculator Games

Educational games and challenges designed to help students practise scientific calculator operations, develop proficiency and reinforce calculator-based problem-solving skills.

### 4. Image-Based Questions

Students can submit images of mathematical questions and receive assistance with relevant scientific calculator methods and techniques.

### 5. Voice Input

The platform supports voice-note input through speech transcription, giving students another way to submit questions.

## The Wider CalMathics Ecosystem

CalMathics AI operates within a broader educational technology initiative that connects scientific calculator education with practical learning resources and school-based programmes.

### CalMathics Mathematics Toolkit

An integrated educational product combining:

- A scientific calculator.
- The CalMathics: Calculator Mathematics textbook.
- A mini storage bag.
- Access to CalMathics AI and digital learning support.

The toolkit connects physical learning tools with AI-supported calculator education.

### TiME Programme

**Technology-integrated Mathematics Education (TiME)** is an educational initiative focused on improving scientific calculator education and the integration of technology into Mathematics teaching and learning.

The programme works with Mathematics teachers and schools through training, assessment and educational support activities.

### Learning Resources

Digital resources that support curriculum-aligned scientific calculator education and practical learning.

### Peer Learning and Mentorship

A separate component of the CalMathics platform that connects students for peer support and mentorship.

Unlike the AI tutor and calculator games, which focus on scientific calculator use, the peer mentorship component supports broader Mathematics learning through student-to-student collaboration.

## Technical Architecture

CalMathics AI is built with Laravel and integrates large language models with curriculum-specific educational resources.

### Technology Stack

| Component              | Technology                            |
| ---------------------- | ------------------------------------- |
| Backend                | Laravel 12                            |
| Programming Language   | PHP 8.2+                              |
| Interactive Components | Livewire 3 and Volt                   |
| Frontend Styling       | Tailwind CSS                          |
| Asset Bundling         | Vite                                  |
| Main AI Provider       | Anthropic API                         |
| Voice Transcription    | OpenAI API                            |
| Database               | Laravel-supported relational database |

### AI Integration

The application uses the Anthropic Messages API for its main AI-powered functionality.

AI integration supports:

- Scientific calculator tutoring.
- Generation of calculator-focused game questions.
- Interpretation of TiME assessment reports.

OpenAI's speech transcription API is also used for optional voice-note transcription.

### Knowledge Retrieval

The tutor uses a curriculum-specific lexical retrieval approach to identify relevant educational content.

The process involves:

1. Processing a student's question into searchable terms.
2. Searching active knowledge documents stored in the database.
3. Scoring matching documents using their titles, categories and content.
4. Selecting the most relevant documents.
5. Adding the retrieved content to the AI request as supporting context.

The current implementation uses keyword-based database search rather than vector embeddings or a vector database.

This approach provides a lightweight way to connect AI-generated explanations with the platform's educational resources.

## Data Handling and Technical Considerations

The application integrates external AI services to process learning requests.

Some important implementation considerations include:

- API credentials are configured through environment variables.
- Retrieved educational content is selected from the application's knowledge database.
- Uploaded question images are sent to the AI service as encoded image data.
- TiME report interpretation uses aggregated assessment information.
- The current tutor implementation does not provide persistent conversational chat history.

AI-generated responses may contain errors and should be used as learning support alongside approved educational materials.

## Repository Structure

The repository contains the Laravel application and its supporting resources.

| Directory    | Purpose                                     |
| ------------ | ------------------------------------------- |
| `app/`       | Application logic, controllers and services |
| `bootstrap/` | Laravel application bootstrap files         |
| `config/`    | Application configuration                   |
| `database/`  | Migrations, seeders and database resources  |
| `docs/`      | Technical and development documentation     |
| `resources/` | Frontend resources and views                |
| `routes/`    | Application routes                          |
| `tests/`     | Automated tests                             |
| `public/`    | Public application assets                   |

## Local Development Setup

### Requirements

- PHP 8.2 or later.
- Composer.
- Node.js and npm.
- A Laravel-supported database.
- An Anthropic API key for the main AI functionality.

### Installation

Clone the repository:

```bash
git clone https://github.com/akpabilmichael/calmathics-ai.git
```

Navigate into the project directory:

```bash
cd calmathics-ai
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database connection and required API credentials in `.env`.

Run database migrations:

```bash
php artisan migrate
```

Build the frontend assets:

```bash
npm run build
```

Start the local development server:

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

**Note:** Some optional workbook and question-bank resources are not included in this public repository. Their corresponding seeders are designed to skip unavailable private data files.

## Testing

The project includes automated tests for selected AI tutor, voice transcription and TiME interpretation functionality.

Run the test suite using:

```bash
php artisan test
```

Additional technical information is available in:

- `docs/AI_ARCHITECTURE.md`
- `docs/DEVELOPMENT.md`

## Educational Impact

CalMathics is built around the belief that scientific calculators should be more than examination tools. Students should understand their functions and know how to apply them effectively in Mathematics.

Through the TiME programme, the initiative has engaged Mathematics teachers and schools in efforts to improve scientific calculator education and technology integration.

CalMathics AI extends this work by providing students with AI-supported calculator learning, practical exercises and interactive challenges.

By connecting educational research, teacher training, physical learning tools and AI, CalMathics aims to make scientific calculator education more accessible and effective.

## Project Leadership

**Founder and Developer: Michael Achumboro Akpabil**

Michael is an Environmental Scientist, software developer, STEM educator and author interested in applying artificial intelligence and educational technology to practical learning challenges.

CalMathics was developed through the work of the CalMathics team.

## Live Demonstration

Explore the complete CalMathics platform:

**[https://www.calmathics.com/](https://www.calmathics.com/)**

The website includes CalMathics AI, calculator learning games, the Mathematics toolkit, TiME programme information, learning resources and peer mentorship.

Visitors interested in the AI project should navigate to the AI tutor and explore its scientific calculator education features.

## Copyright and Usage

Copyright © 2026 CalMathics. All rights reserved.

CalMathics AI is proprietary software developed by CalMathics. This repository is made publicly available for portfolio review and technical evaluation.

Unless expressly authorised in writing by CalMathics, no permission is granted to reproduce, modify, redistribute or commercially exploit the project's original source code or proprietary materials.

Third-party libraries and dependencies remain subject to their respective licences.
