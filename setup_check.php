<?php

declare(strict_types=1);

require __DIR__ . '/db.php';

$config = getDbConfig();
$db = $config['db'];
$hasPdoMysql = extension_loaded('pdo_mysql');
$pdo = $hasPdoMysql ? getPdo() : null;
$missingTables = $pdo instanceof PDO ? missingRequiredTables($pdo) : [];
$databaseError = getDatabaseError();

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function statusBadge(bool $ok): string
{
    return $ok ? '<span class="badge badge--ok">OK</span>' : '<span class="badge badge--bad">Gabim</span>';
}
?>
<!DOCTYPE html>
<html lang="sq">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PutraCare | Kontrolli i databazës</title>
    <link rel="stylesheet" href="styles.css" />
    <style>
      .check-page { max-width: 900px; margin: 0 auto; padding: 3rem 1rem; }
      .check-card { background: white; border: 1px solid var(--border); border-radius: 24px; box-shadow: var(--shadow); padding: 1.5rem; }
      .check-list-db { display: grid; gap: 1rem; padding: 0; list-style: none; }
      .check-list-db li { display: flex; justify-content: space-between; gap: 1rem; border-bottom: 1px solid var(--border); padding-bottom: 0.8rem; }
      .badge { border-radius: 999px; padding: 0.25rem 0.7rem; color: white; font-weight: 900; }
      .badge--ok { background: var(--primary); }
      .badge--bad { background: #b42318; }
      code { background: #eef8f4; border-radius: 8px; padding: 0.1rem 0.35rem; }
      pre { overflow-x: auto; background: #102923; color: white; border-radius: 16px; padding: 1rem; }
    </style>
  </head>
  <body>
    <main class="check-page">
      <p class="eyebrow">PutraCare</p>
      <h1>Kontrolli i lidhjes me MySQL</h1>
      <p>Kjo faqe të tregon pse formulari mund të shfaqë mesazhin: <strong>“Nuk u lidhëm dot me databazën.”</strong></p>

      <section class="check-card">
        <h2>Statusi</h2>
        <ul class="check-list-db">
          <li>
            <span>PDO MySQL extension</span>
            <?= statusBadge($hasPdoMysql) ?>
          </li>
          <li>
            <span>Lidhja me databazën <code><?= h($db['name']) ?></code></span>
            <?= statusBadge($pdo instanceof PDO) ?>
          </li>
          <li>
            <span>Tabelat e webfaqes dhe management app</span>
            <?= statusBadge($pdo instanceof PDO && $missingTables === []) ?>
          </li>
        </ul>

        <h2>Konfigurimi aktual</h2>
        <ul>
          <li>Host: <code><?= h($db['host']) ?></code></li>
          <li>Port: <code><?= h((string) $db['port']) ?></code></li>
          <li>Databaza: <code><?= h($db['name']) ?></code></li>
          <li>Përdoruesi: <code><?= h($db['user']) ?></code></li>
          <li>Password: <code><?= $db['pass'] === '' ? 'bosh' : 'e vendosur' ?></code></li>
        </ul>

        <?php if ($databaseError): ?>
          <h2>Gabimi nga MySQL</h2>
          <p><code><?= h($databaseError) ?></code></p>
        <?php endif; ?>

        <?php if ($missingTables !== []): ?>
          <h2>Tabela që mungojnë</h2>
          <p><?= h(implode(', ', $missingTables)) ?></p>
        <?php endif; ?>

        <h2>Si ta rregullosh</h2>
        <ol>
          <li>Ndeze MySQL në XAMPP/MAMP/WAMP.</li>
          <li>Importo file-in <code>schema.sql</code> në phpMyAdmin; ai krijon tabelat për webfaqen, pyetjet, përdoruesit, kafshët, oraret e takimeve, faturat dhe inventarin.</li>
          <li>Nëse password-i i MySQL nuk është bosh, kopjo <code>config.local.example.php</code> si <code>config.local.php</code> dhe ndrysho <code>pass</code>.</li>
          <li>Rifresko këtë faqe. Kur të gjitha statuset janë OK, provo përsëri formularin.</li>
        </ol>

        <pre>mysql -u root -p &lt; schema.sql</pre>
        <p><a class="button button--primary" href="index.php#kontakt">Kthehu te formulari</a></p>
      </section>
    </main>
  </body>
</html>


