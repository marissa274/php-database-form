<?php function makeInput($data){?>
  <label for ="<?= $data["name"] ?>" class="form-label">
    <?= $data["label"] ?>
   </label>
    <input type="<?= $data["type"] ?>"
           name="<?= $data["name"] ?>"
           id="<?= $data["name"] ?>"
           class="form-control <?= !empty ($data["error"]) ? 'is-invalid' : ''  ?>"
           value="<?= $data["value"] ?>"
           placeholder="<?= $data["placeholder"] ?>">

           <?php if (!empty($data["error"])){  ?>
                      <p class="invalide-feedback"><?= $data["error"] ?></p>
                  <?php } ?>

<?php } ?>

