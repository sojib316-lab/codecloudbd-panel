<div class="container cc-home">
  <h1><?= htmlspecialchars(ucfirst($user)) ?></h1>
  <div class="cc-home-sub"><?= htmlentities($_SESSION["APP_NAME"]) ?></div>

  <div class="cc-group">
    <div class="cc-group-title">Websites</div>
    <div class="cc-grid">
      <a class="cc-tile" href="/list/web/"><i class="fas fa-earth-americas"></i>Domains</a>
      <a class="cc-tile" href="/fm/"><i class="fas fa-folder-open"></i>File Manager</a>
      <a class="cc-tile" href="/list/dns/"><i class="fas fa-book-atlas"></i>DNS</a>
      <a class="cc-tile" href="/list/web/"><i class="fas fa-lock"></i>SSL</a>
    </div>
  </div>

  <div class="cc-group">
    <div class="cc-group-title">Email</div>
    <div class="cc-grid">
      <a class="cc-tile" href="/list/mail/"><i class="fas fa-envelopes-bulk"></i>Email Accounts</a>
      <a class="cc-tile" href="/list/mail/"><i class="fas fa-envelope"></i>Webmail</a>
      <a class="cc-tile" href="/list/mail/"><i class="fas fa-ban"></i>Spam Filter</a>
      <a class="cc-tile" href="/list/mail/"><i class="fas fa-share"></i>Forwarders</a>
    </div>
  </div>

  <div class="cc-group">
    <div class="cc-group-title">Databases</div>
    <div class="cc-grid">
      <a class="cc-tile" href="/list/db/"><i class="fas fa-database"></i>Databases</a>
      <a class="cc-tile" href="/add/db/"><i class="fas fa-circle-plus"></i>Add Database</a>
      <a class="cc-tile" href="/list/db/"><i class="fas fa-user-gear"></i>DB Users</a>
      <a class="cc-tile" href="/list/backup/"><i class="fas fa-file-zipper"></i>Backups</a>
    </div>
  </div>

  <div class="cc-group">
    <div class="cc-group-title">Advanced</div>
    <div class="cc-grid">
      <a class="cc-tile" href="/list/cron/"><i class="fas fa-clock"></i>Cron Jobs</a>
      <a class="cc-tile" href="/list/terminal/"><i class="fas fa-terminal"></i>Terminal</a>
      <a class="cc-tile" href="/list/stats/"><i class="fas fa-chart-line"></i>Statistics</a>
      <a class="cc-tile" href="/list/server/"><i class="fas fa-gear"></i>Server Settings</a>
      <a class="cc-tile" href="/list/firewall/"><i class="fas fa-shield-halved"></i>Firewall</a>
      <a class="cc-tile" href="/list/log/"><i class="fas fa-clock-rotate-left"></i>Logs</a>
      <a class="cc-tile" href="/list/user/"><i class="fas fa-users"></i>Users</a>
      <a class="cc-tile" href="/edit/user/?user=<?= htmlspecialchars($user) ?>&token=<?= $_SESSION["token"] ?>"><i class="fas fa-circle-user"></i>Account</a>
    </div>
  </div>
</div>
