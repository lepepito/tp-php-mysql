<?php // Un message du fil ($message). Ceux de l'utilisateur connecté ont la classe « moi ». ?>
<li class="message<?= $message['pseudo'] === ($_SESSION['pseudo'] ?? '') ? ' moi' : '' ?>"
    data-id="<?= $message['id'] ?>" style="--teinte: <?= teinte($message['pseudo']) ?>">
    <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($message['pseudo'], 0, 1))) ?></span>
    <div class="bulle">
        <div class="meta">
            <strong class="pseudo"><?= e($message['pseudo']) ?></strong>
            <time datetime="<?= e($message['envoye_le']) ?>"><?= heure($message['envoye_le']) ?></time>
        </div>
        <p><?= e($message['contenu']) ?></p>
    </div>
</li>
