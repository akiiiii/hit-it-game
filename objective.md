# Challenge: “Fastest Finger”

## Intro

“I’m a man of simple tastes. I'm always satisfied with the best.”
― Oscar Wilde

This coding challenge is one part of our recruiting process where you can show us your best coding and general problem solving skills using a relatively short amount of time. Candidates typically spend between one and four hours on this challenge.

Developers at Goodgame Studios enjoy a lot of freedom; we take ownership of entire features from design to implementation to testing and deployment. We don’t tell you how to do things because we assume you know best and you’ll do your best.

---

## Goal (1–4 hours)

Build a tiny reaction-time game in Angular that talks to a Symfony API for persistent highscores. Optional real-time updates earn bonus points.

---

## The Game (Frontend, Angular, mobile first)

If you’re a backend-only developer you are welcome to skip writing a frontend; write integration tests for the API instead, and/or a CLI.

- On “Start,” wait a random delay (0.8–2.5s), then show “Tap!” (or change color).
- When the user clicks/presses, show the reaction time in ms.
- Let the user enter a display name and submit the score to the server.
- Show a leaderboard (top 10) from the backend.
- Basic, tidy styling; mobile first.

---

## The API (Backend, Symfony)

If you’re a frontend-only developer, you’re welcome to skip this part and simulate it on the frontend.

- Design and implement an API to retrieve and persist highscores.

---

## Stretch (bonus, not required)

- WebSocket/SSE: `/api/stream/scores` to push new top-10 to connected clients.
- JWT-lite: anonymous session token from `POST /api/session` and require it to submit (tests handling headers).
- Simple E2E test (one happy path).

---

## Remarks

- This is your solution and you own it end to end. You are free to decide the design, implementation, docs, etc.
- If you have questions, feel free to ask any time.
- You’re free to write this in your preferred language and environment.
- Invest a reasonable amount of time, no more and no less.
- Feel free to implement this as a function, a class, a library, a CLI tool, a microservice, a bot, etc.
- Your code must be correct and you must prove that it works as intended (docs, testing, coverage).
- We appreciate a smart algorithm; we’ll look at your way of problem-solving and how elegantly your solution performs with minimal resources.
- We’re looking for pragmatic, simple solutions—no over-engineering.
- We value flexible designs that can be extended later.
- A clean build and deployment setup is appreciated.

---

Once you’re done, please zip your solution and e-mail it back to us.  
If you have a public demo, include the URL. Include everything needed to run your solution; instructions are helpful.

Please don’t hesitate to contact us through our Application management system.

Thank you very much for investing your time in this challenge. We know your time is valuable and appreciate your effort.
