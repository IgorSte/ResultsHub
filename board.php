<?php
    if ($board_id) {
        $board = $db->get_one('SELECT b.*, p.name as project_name from boards as b left join projects as p on b.project_id = p.id where b.id = $1', [$board_id]);
        
        if (!$board) {
            echo 'Board ID is wrong';
            exit;
        }
    } else {
        echo 'Board ID is wrong';
        exit;
    }
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="project-avatar"><i class="bi bi-<?= $board['icon'] ?>"></i></div>
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $board['project_name'].' / '.$board['name'] ?></h1>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-light rounded-pill px-4 py-2 border-0 shadow-sm text-primary" style="background: white;"
            title="Edit new section to the board"
            data-bs-toggle="modal" 
            data-bs-target="#sectionEditModal"
            data-section-id="-1"
            data-section-name=""
            data-section-color=""
            data-section-is_archived="0"
            data-section-comment=""
            data-section-board-id="<?= $board['id'] ?>">
            <i class="bi bi-plus-square-dotted me-2"></i>Section
        </button>
        <button class="btn btn-light rounded-pill px-4 py-2 border-0 shadow-sm text-primary" style="background: white;"
            title="Edit the board"
            data-bs-toggle="modal" 
            data-bs-target="#boardEditModal"
            data-board-id="<?= $board['id'] ?>"
            data-board-name="<?= escape_string($board['name']) ?>"
            data-board-alias="<?= escape_string($board['alias']) ?>"
            data-board-icon="<?= $board['icon'] ?>"
            data-board-is_archived="<?= $board['is_archived'] ?>"
            data-board-comment="<?= escape_string($board['comment']) ?>"
            data-board-project_id="<?= $board['project_id'] ?>"
            data-board-notifier_enabled="<?= $board['notifier_enabled'] ?>"
            data-board-notifier_id="<?= $board['notifier_id'] ?>"
            data-board-notifier_threshold="<?= $board['notifier_threshold'] ?>"
            data-board-notifier_title="<?= escape_string($board['notifier_title']) ?>"
            data-board-notifier_destination="<?= escape_string($board['notifier_destination']) ?>">
            <i class="bi bi-pencil me-2"></i>Board
            <?php if ($board['notifier_enabled'] == 't') echo '<i class="bi bi-bell-fill"></i>'; ?>
        </button>
    </div>
</div>

<div class="modern-card mb-4">
    <div class="card-header-gradient d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-5 text-primary"></i>
            <span class="fw-semibold">About the dashboard</span>
        </div>
    </div>
    <div class="px-4">
        <div class="row">
            <div id="board_comment" class="edit_comment_buttons p-3 pb-4">
                <span id="board_comment_parsed" style="flex: 1;"><?= parse_comment($board['comment']) ?></span>
                <button type="button" class="btn btn-light btn-sm rounded-circle p-1" style="width: 36px; height: 36px;"
                    title="Edit the comment"
                    onclick="
                        document.getElementById('board_comment').style.display = 'none';
                        document.getElementById('board_comment_edit').style.display = 'block';"
                    >
                    <i class="bi bi-chat"></i>
                </button>
            </div>
            <div id="board_comment_edit" style="display: none" class="p-3">
                <textarea class="form-control comment_textarea" id="board_comment_row" rows=12 style="width: 100%"><?= $board['comment'] ?></textarea>
                <span class="d-flex justify-content-end gap-2 mt-2">
                    <button type="button" class="btn btn-primary rounded-pill px-4" id="project_edit_save" onclick="board_comment_save(<?= $board['id'] ?>)">
                        <i class="bi bi-disc me-2"></i>Save
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal"
                        onclick="
                            document.getElementById('board_comment').style.display = 'flex';
                            document.getElementById('board_comment_edit').style.display = 'none';"
                        >
                        <i class="bi bi-x-lg me-2"></i>Close
                    </button>   
                </span>
            </div>
        </div>
    </div>
</div>

<div id="board_container">
<?= render_board($board_id) ?>
</div>
