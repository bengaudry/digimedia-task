# Task report

## Part A - Experience beyond the CV

### 1. Describe one technical project you personally participated in. What was the goal, what was your role, and what exactly did you implement yourself?

Last year, I started working on a Firefox extension called Side by Side. While browsing, I was frustrated by the fact that Firefox did not have a split view functionality, and that no extension that I found was satisfying to me. I handled the project architecture (background script, split view page, settings), the communication between the processes, and the split-view itself.

The extension has now reached 200 users, and the project attracted an open-source contributor who helped me for minor fixes and features.


### 2. Give an example of a technical problem you had to debug. What was broken, how did you check it, and what eventually fixed the problem?

As I started this project for myself only, I coded very rapidly with no solid architecture, and no real communication patterns. It was only a prototype at the time.

However, the extension got to 100 users quite rapidly, and it was full of small issues. Most of these issues were due to the desynchronization between the background process, and the frontend process. For example, the URIs displayed in the view were not synchronized properly with the URIs in the background, and when the user closed the split view, the wrong tab would close.

To fix those issues, and make the code more maintainable as well as secure, I decided to rework the entire context / Inter-Process Communication (IPC) handling. I designed the architecture to revolve around the background script as a single source of truth all the time. If a process (settings, split view, popup...) needs crucial information, it asks the background script for the current value. Moreover, whenever the context in the background is updated, it dispatches the update to the other contexts of the other processes.


### 3. Which technical area do you want to improve next, and how exactly will you study it?

Even though I have a solid background in web development and software development in general, I believe I lack knowledge in cybersecurity. I am aware of basic attacks (SQL injection, DDOS attacks, brute force, XSS attacks...), but I believe my skills in cybersecurity have to be improved.

I generally like starting to learn a new topic by watching videos as the explanations cover the basics, but enough to give me ideas of what to learn next. I also found I am learning better by listening to someone.

When I have a general understanding of the subject, I will start reading official documentations on MDN for example. It can be hard to find documentation and articles about a subject I don't know about, so I would ask an AI to recommend to me relevant articles about this topic. To go even further I will check books recommendation on the topic, and select one to buy for reading. Generally there are also GitHub repositories that allow you to learn by doing, so I will try to find one as well.


### 4. What are your strongest programming areas? Mention the direction, language, or technology where you feel most confident.

I certainly feel very confident in the web development area, especially frontend even though I am now very comfortable with backend technologies. Indeed, web development is how I got into coding, and in addition to the courses I had at school, I have made multiple projects on my own such as Side by Side I mentioned earlier, and Studyswipe, a web application to study with flashcards.

I am globally very comfortable with the entire javascript ecosystem from frontend technologies such as React, Vue, to backend technologies such as Express.js and Node.js. I am also comfortable with Next.js.



## Part B - Git Thinking

### 5. What makes a commit message good? Give three examples: bad, acceptable, and good.

A git commit message specify what the commit type is (fix, update, performance, styles...), and it must be precise about the contents of the commit. The developer reading the name of the commit must instantly understand what has been done and where, without necessarily reading the entire diff.

A bad commit message is for example : "perf", "trying again", "commit"
An acceptable commit message is for example : "perf: optimize background script"
A good commit message would be : "perf: optimize background script by removing useless verifications"

If it is too long, it is good practice to put some of the explanation in the commit description body.


### 6. A colleague pushed code that broke the main branch. What would you do first?

First of all, I would notify my colleagues on whatever chat we use (slack, teams, etc.) that the main branch is broken, so that they don't pull code from it.

Then I would go see the person that pushed the broken commit, and see with him if it can be fixed quickly. If it is the case, I let him push the fix quickly. If it is not the case, we would run `git revert` to go back to the previous commit that worked. Then my colleague would be able to debug the issue on his machine without blocking the main branch.

Also, if the main branch is linked to CI/CD, I would try to see with other colleagues if the production is still OK.


### 7. Which files should usually not be committed to a repository? Give examples for a web application

All the following files/folders must be put in the .gitignore file :

- Environment variables (.env, .env.local)
- Dependencies (node_modules, vendor)
- Build outputs (dist, build, .next)
- Cache (__pycache__)
- IDE files (.vscode, .idea)



## Part C - Docker / Environment Understanding

### 8. Explain what Docker is and why a development team may use it.

If we take the example of a web application, developers will have the same versions of npm packages because of package.json, however, nothing ensures that they have the same node version, the same scripts installed on their computer, the right package manager...

By using Docker, you create containers that simulate a machine with exactly the right software needed for the project. This avoids the famous issue of 'it works on my machine'.
It simplifies the startup phase of a project, because instead of installing tools manually, developers just have to run `docker compose up`.

It is also very important to ensure that the project will work in production.


### 9. What is the difference between an image and a container?

Docker Images are static templates available in registries like Docker Hub. For example, Postgres has an official docker image on Docker Hub. They can also be defined with the Dockerfile, and built using `docker build`.

Containers are live instances of images, a bit like what a process is to a program in Linux.


### 10. What is docker-compose.yml used for?

docker-compose.yml is a configuration file to define Docker projects with multiple containers.
For a web project, you could define a Node.js container alongside a PostgreSQL container, and configure their network, volumes, and environment variables in one place. Then the entire stack can be started with `docker compose up` instead of running and configuring each container manually.


### 11. If a web app works on one developer’s computer but not on another, how can Docker help?What problems may still remain?

Docker helps by standardizing the tools used between the same developers of a project (by specifying the exact version of each tool needed for the project). That way, if the web app works on one developer’s computer, it should work on the other as well.

Some problems still remain, for example environment variables that have to be set up by the developer. The app can also rely on external services that are not containerized such as third-party APIs.



## Part D - Backend / Framework Thinking

### 12. Why do developers use a framework such as Laravel or Symfony?

Frameworks have a lot of advantages such as a clear code structure that is understandable by every developer, common features that are handled directly by the framework (routing for example), security protections such as authentication, sql injection protection.
They generally have a huge community with great documentation, as well as packages to speed up the development.
For big projects it allows the dev team to focus on the app features, and not on the boilerplate code.

### 13. What must always be validated on the backend, even if the frontend already performs validation?

The backend must always validate user input. The frontend validation is only made to give a better feedback to the users, and to avoid sending bad requests to the backend when the error can be detected on the frontend. However, the frontend lives on the users browsers, and they can easily bypass the frontend verifications. The backend is on the server and cannot be modified by the users. That is why the backend must always double check the data it receives, to ensure in the first place that it is correct (that a field is not empty for example), but also to ensure that there is no danger in that data (SQL injection for example). Also, the frontend is not the only one that can make requests to the backend, so if a request is made via curl for example, it also have to be processed on the server.


### 14. What is the difference between authentication and authorization?

Authentication is to check who the user is (for example via email and password), while authorization is to check whether the user has the access to a resource / functionality (for example prevent a user to access the admin dashboard if he is not administrator).


### 15. What should an API return when validation fails? Provide an example response structure.

An API should return a clear error message, as well as the list of errors in the request. It must also return the right http code.

For example, if a user tries to sign in without filling the inputs, the API could return something like the following json along with a 400 http code :

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": "The email field is required.",
    "password": "The password must be at least 8 characters."
  }
}
```


## Part F - Web Application / Product Thinking

### 16. Which frontend screens or states does the user need?

The user needs 3 frontend screens :
- An upload page where they can click on upload or drop a file
- A waiting screen while the document is processed (where they can see the list of the files processed, the progress...)
- A page to download the processed document in the end, that displays the error if one happened.


### 17. Which backend entities/tables would you expect?

I would imagine a Document entity to store the metadata of the documents uploaded by the users, a Job entity that represents the processing job (document reference, status, time of arrival, errors, etc.), and a ProcessedDocument entity to store the metadata of the processed document.

If the service needs authentication, we would need other entities such as User, Session, Account...

### 18. Which background jobs may be required?

I imagine two background jobs here, one to process the file on a separate thread without blocking the http server, and a background job would be required to delete the files uploaded by the user after they have been processed, or if they have been on the server for too long without being processed. It would prevent the storage of the server to be full rapidly.


### 19. What could go wrong if two users upload files at the same time?

Depending on how the service is coded, too many requests at the same time would overwhelm the server, and it could lead to very slow processing times, or crashes. To avoid that, the server needs to implement a queue system to process files in the order they arrived.


### 20. Mini Task C1 - Read and Explain docker-compose.yml

The docker-compose file describes three services :

- `app`: The PHP application built from a local Dockerfile. It is not directly accessible. The app code is in `/var/www/html`.

- `web`: The nginx server that forwards requests to the PHP application. It runs on port 80 inside the container and is available on port 8080. It has a custom configuration file at ./nginx/default.conf

- `db`: The mysql database that runs on port 3306 and is available on port 3306. The database data is stored in the docker volume db_data in the folder `/var/lib/mysql` (so data is persistent when container restarts).


Is has some issues :
- Hardcoded passwords in the file that will be commited to git. They should be in a .env file.
- The database password is secret and the root password is root, which does not seem very secure.
- The database is open on port 3306, so anyone on the network can connect to the database directly. It is not necessary since the app container can connect directly.


### 21. Mini Task C2 - Debugging Scenario

I would follow these steps in order :

1. Check if the database container is running correctly
2. Check if the credentials are correct
3. Check if the app is using the right hostname (not localhost, but db in this case)
4. Check if the app is using the right port (3306)
5. Check if there is a network issue
6. Check if the environment variables are correctly passed to the app


### 22. Mini Task D1 - Find Problems in PHP Code

This code contains a lot of issues on the security aspect as well as on the good practice aspect.

- SQL injection

The use of raw $_POST fields is dangerous and can lead to SQL injections. Instead of passing the variables into the string with string concatenation, we need to use prepared statements.

- No verification on input

The function does not check whether the name, the email or the role is correct. They could be empty strings, or not in the expected format.

- Role security leak

Right now the role is defined by the API caller. This means that I can call the API and pass a role of ADMIN, which would grant me every privilege.

- Error handling

The function has no error handling at all. In each case it will print "User created" even if it is not the case. The function needs a try/catch statement with proper error handling, and it needs to return whether the insert has worked or not.

- No typing

Even though typing is optionnal in PHP, right now $conn could be anything, and the function could return anything. The typing must be improved.


This code fixes the issues above :
```php
<?php
function createUser(PDO $conn) : bool {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    if (empty($name) || empty($email) || empty($role)) {
        echo "All fields are required";
        return false;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        return false;
    }

    if ($role != 'user') {
        echo "Invalid role";
        return false;
    }

    try {
        $sql = "INSERT INTO users (name, email, role) VALUES (:name, :email, :role)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
    
    echo "User created";
    return true;
}
?>
```

It would still be better to have a real logging system rather than just echoing, and a real role validation function for this.


### 23. Part G - Practical Assignment

I chose the option G1 (CRUD prototype). You can find all instructions to run the project in the `README.md` file.
