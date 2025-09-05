<?php
include('../../Conexion/conexion_mysqli.php');
include('../../Model/Model_gb_global.php');
include('../../control_session.php');
include('../menu.php');
?>
<!DOCTYPE html>
<html lang="en">

<?php 
$dato1=13;
$dato2=70;
$dato3=1;
			include 'headerh.php';
			?>

      <!-- /top navigation -->

      <!-- page content -->
      <div class="right_col" role="main">
        <div class="">
          <div class="clearfix"></div>
          <div class="row">
            <div class="col-md-12 col-sm-12">
              <div class="x_panel">
                <div class="x_title">
                  <h2>CECOS</h2>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                  <div class="row">
                    <!-- Contenedor para el Registro -->
                    <div class="col-md-4 col-sm-12">
                      <div class="x_panel">
                        <div class="x_title">
                          <h2>Registro</h2>
                          <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                          <form id="registro-area-form">
                            <div class="form-group row">
                              <label for="area" class="col-form-label col-md-3 col-sm-3 label-align"
                                style="text-align: left">CECO<span style="color: red;">*</span></label>
                              <div class="col-md-9 col-sm-9">
                                <input type="text" id="ceco"  name="ceco" class="form-control" placeholder="" required/>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="area" class="col-form-label col-md-3 col-sm-3 label-align"
                                style="text-align: left">Descripción</label>
                              <div class="col-md-9 col-sm-9">
                                <input type="text"  id="descripcion"  name="descripcion"  class="form-control" placeholder="" />
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="area" class="col-form-label col-md-3 col-sm-3 label-align"
                                style="text-align: left">CD</label>
                              <div class="col-md-9 col-sm-9">
                                <select  name="cd" id="cd"  class="form-control">
                                <option>Guayaquil</option>
                          <option>Quito</option>
                          <option>Babahoyo</option>
                          <option>Machala</option>
                          <option>Manta</option>
                          <option>Milagro</option>
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="area" class="col-form-label col-md-3 col-sm-3 label-align"
                                style="text-align: left">Empresa</label>
                              <div class="col-md-9 col-sm-9">
                                <select  name="empresa" id="empresa"  class="form-control">
                                  <option>Logiran</option>
                                  <option>Transpenac</option>
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                                                            <div class="col-md-12 text-right" id="create_cliente">
                                                                <button type="button" class="btn btn-primary"  id="btn_save_cliente" >
                                                                    <i class="fa fa-save"></i> Registrar
                                                                </button>
                                                            </div>

                                                            <div class="col-md-12 text-right" id="editar_cliente" style="display: none;">
                                                                <button type="button"  id="btn_editar_cliente" class="btn btn-primary">
                                                                    <i class="fa fa-save"></i> Editar
                                                                </button>
                                                            </div>


                                                        </div>

                          </form>
                        </div>
                      </div>
                    </div>

                    <!-- Contenedor para la Tabla -->
                    <div class="col-md-8 col-sm-12">
                      <div class="x_panel">
                        <div class="x_title">
                          <h2>Consulta</h2>
                          <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                          <div class="card-box table-responsive">
                            <table id="table_clientes" class="table table-striped table-bordered" style="width:100%">
                              <thead>
                                <tr>
                                  <th class="text-center align-middle">#</th>
                                  <th class="text-center align-middle">CECO</th>
                                  <th class="text-center align-middle">Descripci&oacute;n</th>
                                  <th class="text-center align-middle">CD</th>
                                  <th class="text-center align-middle">Empresa</th>
                                  <th class="text-center align-middle">Acciones</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td class="text-center align-middle">1</td>
                                  <td class="text-center align-middle">258A0B9904</td>
                                  <td class="text-center align-middle">GA GERENCIA GENERAL</td>
                                  <td class="text-center align-middle">Guayaquil</td>
                                  <td class="text-center align-middle">Logiran</td>
                                  <td class="text-center align-middle">
                                    <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                  </td>
                                </tr>
                                <tr>
                                  <td class="text-center align-middle">2</td>
                                  <td class="text-center align-middle">258A0C9904</td>
                                  <td class="text-center align-middle">GA ADM</td>
                                  <td class="text-center align-middle">Quito</td>
                                  <td class="text-center align-middle">Logiran</td>
                                  <td class="text-center align-middle">
                                    <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                  </td>
                                </tr>
                                <tr>
                                  <td class="text-center align-middle">3</td>
                                  <td class="text-center align-middle">258A0E9904</td>
                                  <td class="text-center align-middle">CIF TI (SISTEMAS)</td>
                                  <td class="text-center align-middle">Guayaquil</td>
                                  <td class="text-center align-middle">Logiran</td>
                                  <td class="text-center align-middle">
                                    <button class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /Contenedor para la Tabla -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /page content -->

      <!-- footer content -->
       
				<?php 
			include 'footerh.php';
			?>

  <script>
    document
      .getElementById("menu_toggle")
      .addEventListener("click", function () {
        var logo = document.querySelector(".site_title img");
        if (logo.classList.contains("small-logo")) {
          logo.classList.remove("small-logo");
        } else {
          logo.classList.add("small-logo");
        }
      });
  </script>
  <script>
    $(document).ready(function () {
      // Recupera el número de tareas desde localStorage
      const taskCount = localStorage.getItem('taskCount') || 0; // Si no hay valor, usa 0 por defecto
      document.getElementById('task-count').textContent = taskCount;
    });
  </script>
  
  
	<?php 
	include 'modales.php';
	?>

</body>

</html>



<script src="../funciones.js"></script>
  <script src="./js/cecos.js"></script>