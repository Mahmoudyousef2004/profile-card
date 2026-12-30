<?php
// Week 11 - Task 01: Profile Card Generator

$people = [
    [
        "name"      => "Ahmad Hassan",
        "role"      => "Developer",
        "skills"    => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "1.jpg"
    ],
    [
        "name"      => "Sara Ali",
        "role"      => "Designer",
        "skills"    => ["Figma", "CSS3", "UI/UX"],
        "image_url" => "2.jpg"
    ],
    [
        "name"      => "Omar Khalid",
        "role"      => "Manager",
        "skills"    => ["Planning", "Agile", "Leadership"],
        "image_url" => "3.jpg"
    ],
    [
        "name"      => "Mahmoud Omar Yousef",
        "role"      => "Analyst",
        "skills"    => ["SQL", "Python", "Data Analysis"],
        "image_url" => "4.jpg"
    ],
    [
        "name"      => "Khaled Naser",
        "role"      => "Tester",
        "skills"    => ["QA", "Testing", "Bug Tracking"],
        "image_url" => "5.jpg"
    ]
];

function getCardColor(string $role): string {
    return match ($role) {
        "Developer" => "#7c4dff",
        "Designer"  => "#ff4081",
        "Manager"   => "#00bfa5",
        "Analyst"   => "#ff6d00",
        "Tester"    => "#2979ff",
        default     => "#757575",
    };
}

function renderCard(array $person): string {
    $color = getCardColor($person["role"] ?? "");
    $name  = htmlspecialchars($person["name"] ?? "", ENT_QUOTES, "UTF-8");
    $role  = htmlspecialchars($person["role"] ?? "", ENT_QUOTES, "UTF-8");
    $image = htmlspecialchars($person["image_url"] ?? "", ENT_QUOTES, "UTF-8");

    $safeSkills = array_map(function ($skill) {
        return htmlspecialchars($skill, ENT_QUOTES, "UTF-8");
    }, $person["skills"] ?? []);
    $skillsHtml = implode(", ", $safeSkills);

    return <<<HTML
    <div class="card">
        <div class="card-color-bar" style="background: {$color};"></div>
        <div class="card-body">
            <img src="{$image}" alt="{$name}">
            <h3>{$name}</h3>
            <span class="role" style="color: {$color}; background: {$color}18; border: 1px solid {$color}40;">{$role}</span>
            <div class="skills">{$skillsHtml}</div>
        </div>
    </div>
HTML;
}

$totalPeople = count($people);
$searchQuery = trim($_GET["search"] ?? "");
$filteredPeople = $people;

if ($searchQuery !== "") {
    $filteredPeople = array_values(array_filter($people, function (array $person) use ($searchQuery): bool {
        return stripos($person["name"], $searchQuery) !== false;
    }));
}

$currentDate = date("F j, Y");
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator | Week 11</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e2dfe0;
            color: #361622;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header {
            background: linear-gradient(135deg, #d9d3d5, #e9e7e8);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #b02b5c;
        }
        .header h1 { font-size: 1.9rem; color: #431023; margin-bottom: 5px; }
        .header h1 span { color: #a71d50; }
        .header p { color: #724656; font-size: 0.95rem; }

        .container { flex: 1; max-width: 1100px; width: 100%; margin: 0 auto; padding: 30px 20px; }

        .stats {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: #f0f0f0;
            border: 1px solid #b02b5c;
            border-radius: 12px;
            padding: 15px 28px;
            text-align: center;
            min-width: 180px;
        }
        .stat-box .number { font-size: 1.5rem; font-weight: 800; color: #a71d50; }
        .stat-box .label { font-size: 0.85rem; color: #724656; }

        .search-form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .search-form input[type="text"] {
            background: #f8f8f8;
            border: 2px solid #cec5c8;
            color: #431023;
            padding: 11px 18px;
            border-radius: 30px;
            font-size: 0.98rem;
            width: 300px;
            max-width: 100%;
            outline: none;
            font-family: inherit;
        }
        .search-form input[type="text"]:focus {
            border-color: #a71d50;
            box-shadow: 0 0 0 3px rgba(167, 29, 80, 0.12);
        }
        .search-form button {
            background: #a71d50;
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 30px;
            font-size: 0.96rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .search-form button:hover { background: #7d143a; }
        .clear-link {
            color: #a71d50;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 6px 12px;
        }
        .clear-link:hover { text-decoration: underline; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }
        .card {
            background: #f0f0f0;
            border: 1px solid #cec5c8;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        }
        .card:hover {
            transform: translateY(-4px);
            border-color: #b02b5c;
            box-shadow: 0 10px 24px rgba(67, 16, 35, 0.12);
        }
        .card-color-bar { height: 6px; }
        .card-body { padding: 24px 20px; text-align: center; }
        .card-body img {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 14px;
            border: 3px solid #b02b5c;
        }
        .card-body h3 { color: #431023; font-size: 1.15rem; margin-bottom: 6px; }
        .card-body .role {
            font-size: 0.82rem;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .card-body .skills span {
            display: inline-block;
            background: #f8f8f8;
            border: 1px solid #d8d3d5;
            color: #361622;
            padding: 3px 10px;
            border-radius: 12px;
            margin: 3px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px 20px;
            background: #f0f0f0;
            border: 1px dashed #b02b5c;
            border-radius: 12px;
            color: #724656;
            font-size: 1rem;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background: #d3cbce;
            border-top: 2px solid #b02b5c;
            color: #724656;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 &mdash; Task 01: PHP Arrays, Functions &amp; Loops</p>
</div>

<div class="container">
    <div class="stats">
        <div class="stat-box">
            <div class="number"><?php echo $totalPeople; ?></div>
            <div class="label">Total People</div>
        </div>
        <div class="stat-box">
            <div class="number"><?php echo htmlspecialchars($currentDate, ENT_QUOTES, "UTF-8"); ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>

    <form class="search-form" method="GET" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8"); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="cards-grid">
        <?php if (!empty($filteredPeople)): ?>
            <?php foreach ($filteredPeople as $person): ?>
                <?php echo renderCard($person); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <p>No people matched "<?php echo htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8"); ?>".</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
