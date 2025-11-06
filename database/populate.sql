INSERT INTO users (id, name, email, password, profilePicture, reputation, isAdmin, isBlocked) VALUES
(1, 'AdminUser', 'admin@example.com', 'hashed_password_admin', 'https://example.com/pic1.jpg', 0, TRUE, FALSE),
(2, 'Alice95', 'alice@example.com', 'hashed_password_alice', 'https://example.com/pic2.jpg', 0, FALSE, FALSE),
(3, 'BobTheBuilder', 'bob@example.com', 'hashed_password_bob', 'https://example.com/pic3.jpg', 0, FALSE, FALSE),
(4, 'Charlie_Dev', 'charlie@example.com', 'hashed_password_charlie', NULL, 0, FALSE, FALSE),
(5, 'DianaPrince', 'diana@example.com', 'hashed_password_diana', 'https://example.com/pic4.jpg', 0, FALSE, FALSE),
(6, 'EveOnline', 'eve@example.com', 'hashed_pw_eve', NULL, 0, FALSE, FALSE),
(7, 'FrankCoder', 'frank@example.com', 'hashed_pw_frank', 'https://example.com/pic6.jpg', 0, FALSE, FALSE),
(8, 'GraceHopperFan', 'grace@example.com', 'hashed_pw_grace', NULL, 0, FALSE, FALSE),
(9, 'HenryTheTraveler', 'henry@example.com', 'hashed_pw_henry', NULL, 0, FALSE, FALSE),
(10, 'IvyPlays', 'ivy@example.com', 'hashed_pw_ivy', 'https://example.com/pic7.jpg', 0, FALSE, FALSE);


INSERT INTO tag (id, name) VALUES
(1, 'Programming'),
(2, 'LifeHacks'),
(3, 'Travel'),
(4, 'Cooking'),
(5, 'Science'),
(6, 'Sports');


INSERT INTO groups (id, name, description, creator_id, isActive) VALUES
(1, 'Web Development Enthusiasts', 'A group for discussing all things web development.', 1, TRUE),
(2, 'Global Explorers', 'Share your travel stories and tips.', 2, TRUE),
(3, 'Gourmet Recipes', 'For the love of good food and cooking.', 3, TRUE),
(4, 'Science Talk', 'Discuss physics, biology, and everything scientific.', 5, TRUE),
(5, 'Gamers United', 'Share gaming tips and achievements.', 10, TRUE),
(6, 'Healthy Living', 'Nutrition, exercise, and wellbeing.', 8, TRUE);


INSERT INTO group_member (group_id, user_id, status) VALUES
(1, 1, 'member'),
(1, 2, 'member'),
(1, 4, 'member'),
(2, 2, 'member'),
(2, 3, 'invited'),
(3, 3, 'member'),
(3, 5, 'member'),
(1, 3, 'invited'),
(4, 5, 'member'),
(4, 6, 'member'),
(5, 10, 'member'),
(5, 7, 'invited'),
(6, 8, 'member'),
(6, 9, 'member'),
(6, 10, 'invited');


INSERT INTO post (id, title, text, coverPhoto, author_id, group_id, isActive, rating) VALUES
(1, 'Introduction to React Hooks', 'React Hooks offer a powerful way to use state and other React features without writing a class.', NULL, 4, 1, TRUE, 0),
(2, 'My Trip to Japan', 'Just got back from an amazing two weeks exploring Tokyo and Kyoto!', 'https://example.com/japan_cover.jpg', 2, 2, TRUE, 0),
(3, 'Best Banana Bread Recipe', 'Moist, delicious, and easy to make! You only need a few simple ingredients.', NULL, 3, 3, TRUE, 0),
(4, 'Understanding Asynchronous JavaScript', 'A deep dive into Promises, async/await, and the event loop.', NULL, 1, 1, TRUE, 0),
(5, 'The Science of Sleep', 'Why a good night''s sleep is crucial for cognitive function.', NULL, 5, NULL, TRUE, 0),
(6, 'Quantum Mechanics Basics', 'A simple explanation of wave-particle duality.', NULL, 5, 4, TRUE, 0),
(7, 'My Favorite Games of 2024', 'A collection of indie games worth playing.', NULL, 10, 5, TRUE, 0),
(8, 'Healthy Morning Routines', 'Start your day right with these simple habits.', NULL, 8, 6, TRUE, 0),
(9, 'CSS Grid vs Flexbox', 'When to use each layout system effectively.', NULL, 6, 1, TRUE, 0),
(10, 'How to Improve Your Sleep Schedule', 'Practical tips backed by science.', NULL, 9, 6, TRUE, 0);


INSERT INTO comment (id, text, post_id, author_id, isActive, rating) VALUES
(1, 'Great explanation, very clear!', 1, 2, TRUE, 0),
(2, 'Have you tried useEffect for data fetching?', 1, 1, TRUE, 0),
(3, 'Tokyo is incredible! Did you visit the robot restaurant?', 2, 5, TRUE, 0),
(4, 'Adding cinnamon is a game changer for this recipe.', 3, 4, TRUE, 0),
(5, 'I agree, sleep is often overlooked.', 5, 3, TRUE, 0),
(6, 'Love this explanation!', 6, 3, TRUE, 0),
(7, 'Totally agree, 2024 had amazing games.', 7, 4, TRUE, 0),
(8, 'I needed this today, thank you!', 8, 2, TRUE, 0),
(9, 'Grid is perfect for 2D layouts.', 9, 1, TRUE, 0),
(10, 'I struggle with sleep, will try this.', 10, 5, TRUE, 0);

INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1),
(1, 2),
(3, 4),
(4, 1),
(2, 3),
(5, 5),
(6, 5),
(7, 6),
(8, 2),
(9, 1),
(10, 5),
(10, 2);


INSERT INTO user_follows_user (follower_id, followed_id) VALUES
(2, 1),
(3, 2),
(4, 1),
(5, 2),
(1, 3),
(2, 4),
(3, 5),
(4, 5),
(5, 4),
(6, 1),
(7, 2),
(8, 3),
(9, 5),
(10, 4),
(6, 7),
(7, 8),
(8, 9),
(9, 10);


INSERT INTO user_votes_post (user_id, post_id, rating) VALUES
(2, 1, 1),
(3, 1, 1),
(1, 2, 1),
(4, 3, -1),
(5, 3, 1),
(2, 4, -1),
(3, 5, -1),
(6, 6, 1),
(7, 6, 1),
(8, 7, -1),
(9, 8, 1),
(10, 8, 1),
(7, 9, -1),
(8, 9, 1),
(8, 10, 1);


INSERT INTO user_votes_comment (user_id, comment_id, rating) VALUES
(1, 1, -1),
(3, 1, 1),
(4, 2, -1),
(2, 3, 1),
(3, 4, 1),
(1, 5, 1),
(6, 6, -1),
(7, 7, -1),
(8, 8, -1),
(9, 9, 1),
(10, 10, 1);


INSERT INTO user_follows_tags (user_id, tag_id) VALUES
(1, 1),
(2, 3),
(4, 1),
(5, 5);


INSERT INTO report (id, description, reportStatus, type, user_id, post_reported_id) VALUES
(1, 'This post contains inappropriate language.', 'pending', 'post', 2, 5);

INSERT INTO report (id, description, reportStatus, type, user_id, user_reported_id) VALUES
(2, 'User BobTheBuilder is spamming other users.', 'resolved', 'user', 1, 3);

INSERT INTO report (id, description, reportStatus, type, user_id, post_reported_id) VALUES
(3, 'Misleading scientific claims.', 'pending', 'post', 3, 6);

INSERT INTO report (id, description, reportStatus, type, user_id, comment_reported_id) VALUES
(4, 'Inappropriate comment tone.', 'pending', 'comment', 4, 7);

INSERT INTO report (id, description, reportStatus, type, user_id, group_reported_id) VALUES
(5, 'Group contains spam links.', 'pending', 'group', 6, 5);


INSERT INTO notification (id, title, description, notificationType, user_id, post_notify_id, date, notificationRead) VALUES
(1, 'New Upvote on Post', 'Your post "Introduction to React Hooks" received an upvote.', 'rate', 4, 1, CURRENT_DATE, FALSE);

INSERT INTO notification (id, title, description, notificationType, user_id, comment_notify_id, date, notificationRead) VALUES
(2, 'New Comment', 'Alice95 commented on your post "My Trip to Japan".', 'comment', 2, 3, CURRENT_DATE, FALSE);

INSERT INTO notification (id, title, description, notificationType, user_id, group_notify_id, date, notificationRead) VALUES
(3, 'Group Invitation', 'You have been invited to join Global Explorers.', 'invite', 3, 2, CURRENT_DATE, FALSE);
