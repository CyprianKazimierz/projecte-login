<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ./home.php');
    exit();
}
include('../templates/nav_app.php');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['id'])) {
        $id_tasca = $_GET['id'];
        foreach ($_SESSION['tasques'] as $tasca) {
            if ($tasca['id'] == $id_tasca) {
               
?>
                <div class="container mt-5">
                    <div class="row justify-content-center">
                        <div class="col-md-5">
                            <h2 class="text-center mb-4">Modificar Tasca</h2>
                            <form action="../../controller/editar_controller.php" method="POST" class="border p-4 bg-light">
                               
                             <div class="mb-3">
                                    <!-- titol tasca -->
                                    <label for="titol" class="form-label">Titol Tasca</label>
                                    <input type="text" id="titol" name="titol" class="form-control" value="<?= $tasca['titol'] ?>">
                                </div>
                                <div class="mb-3">
                                    <!-- contingut -->
                                    <label for="contingut" class="form-label">Contingut</label>
                                    <textarea class="form-control" name="contingut" id="contingut" rows="10" cols="15"><?= $tasca['contingut']?></textarea>
                                </div>
                                 <!-- Assignatura -->
                                   <div class="mb-3">
                                    <label for="assignatura" class="form-label">Assignatura</label>
                                    <select class="form-select" name="assignatura">
                                        <?php 
                                        
                                            switch($tasca['assignatura']){
                                                
                                                case 'matematiques':
                                                     echo  '<option value="matematiques" selected> matematica</option>';
                                                     echo '<option value="catala"> catala</option>';
                                                     echo '<option value="tutoria">tutoria</option>';
                                                     echo '<option value="castella">castella</option>';
                                                     echo '<option value="angles">angles</option>';
                                                     break;
                                                case 'catala':
                                                    echo  '<option value="matematiques"> matematica</option>';
                                                     echo '<option value="catala" selected> catala</option>';
                                                     echo '<option value="tutoria">tutoria</option>';
                                                     echo '<option value="castella">castella</option>';
                                                     echo '<option value="angles">angles</option>';
                                                     break;
                                                case 'tutoria':
                                                    echo  '<option value="matematiques"> matematica</option>';
                                                     echo '<option value="catala"> catala</option>';
                                                     echo '<option value="tutoria" selected>tutoria</option>';
                                                     echo '<option value="castella">castella</option>';
                                                     echo '<option value="angles">angles</option>';
                                                     break;
                                                case 'castella':
                                                    echo  '<option value="matematiques"> matematica</option>';
                                                     echo '<option value="catala"> catala</option>';
                                                     echo '<option value="tutoria">tutoria</option>';
                                                     echo '<option value="castella" selected>castella</option>';
                                                     echo '<option value="angles">angles</option>';
                                                     break;
                                                case 'angles':
                                                    echo  '<option value="matematiques"> matematica</option>';
                                                     echo '<option value="catala"> catala</option>';
                                                     echo '<option value="tutoria">tutoria</option>';
                                                     echo '<option value="castella">castella</option>';
                                                     echo '<option value="angles"selected>angles</option>';
                                                     break;
                                            }
                                            
                                        ?>                                        
                                    </select>
                                </div>
                                
                                 <div class="mb-3">
                                    <!-- Duracio -->
                                    <label for="duracio" class="form-label">Duracio de la tasca</label>
                                    <input type="text" id="duracio" name="duracio" class="form-control" value="<?= $tasca['duracio'] ?>">
                                </div>
                                
                                 <div class="mb-3">
                                    <!-- alumnes -->
                                    <label for="alumnes" class="form-label">alumnes</label>
                                    <input type="text" id="alumnes" name="alumnes" class="form-control" value="<?= implode(',',$tasca['alumnes']) ?>">
                                </div>
                                
                                <!-- passar parametre id -->
                                    <input type="hidden" name="id" value="<?= $tasca['id'] ?>">

                                <!-- guardar -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

<?php
            }
        }
    }
}
include('../templates/footer.php');
?>