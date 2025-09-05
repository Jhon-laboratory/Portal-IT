
<!--CONTENIDO PAR AMODALS--->


            <!-- MODAL PARA CREAR LAPTOP-->
            <div class="modal fade" id="modal_crear_lap">

<div class="modal-dialog modal-lg centered">
  <div class="modal-content">

    <form id="registro_equipos_edit1">
      <div class="card card-primary card-outline">
        <div class="modal-header">
          <h3 class="card-title" id="addtitulo">
            <i class="fas fa-edit"></i>
            Crear Item
          </h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>


        </div>
        <div class="modal-body">
          <div class="form-group uk-text-center">

            <span style="color:#ff0000; font-size:12px;"> Todos los Campos Con (*) Son Obligatorios</span>

          </div>

          <div class="row">

            <!--  PRIMER DIV   -->
      
      <section class="col-md-3">
              <div class="box box-info">
                <div class="box-body">
                 <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Fecha de Compra:<span style="color:#ff0000;">*</span> </label>
                      <input type="date" id="fecha_lap" name="fecha" class="form-control"
value="<?php echo  date('Y-m-d');?>"/>

<span class="help-block"></span>
                    </div>
                  </div>

                  

                </div>
              </div>
            </section>


               
            <section class="col-md-3">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Costo Compra:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el valor $" id="valor_lap"  />
     </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>



            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-6 col-md-6 col-lg-6">
                    <div class="form-group">
                      <label>CECO:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <select  class="form-control" id="ceco_lap" name="ceco_lap"   >
                      </select>
                    </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>




            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Marca:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group" >
                      <select class="form-control" id="txt_marcalap" onchange="cargarmodelo(this.value)"  placeholder="Ingrese nombre de la empresa">
</select>
  </div>
                    </div>
                  </div>
                </div>
</div>
            </section>

        
            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Modelo:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group" >
                      <select class="form-control" id="txt_modelolap" >
</select>
  </div>
                    </div>
                  </div>
                </div>
</div>
            </section>


            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Serie:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <input type="text" class="form-control" id="serie_lap"    autofocus  placeholder="Ingrese SERIAL NUMBER">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>


            <!--  TERCER DIV   -->
            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">MAC Wifi:</label><span style="color:#ff0000;">*</span>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # MAC" id="macwifi_lap" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">MAC Ethernet:</label><span style="color:#ff0000;">*Solo Laptops*</span>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # MAC" id="maceth_lap" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>




<section class="col-md-6" >
  <div class="box box-info">
    <div class="box-body">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
          <label for="txtcar">Procesador:</label>
        <br>
        <select class="form-control" id="txt_procesadorlaptop"  >
        <option>Core I3</option>
            <option>Core I5</option>
            <option>Core I7</option>
            <option>Core I9</option>
            <option>Dual Core</option>
            <option>INTEL PENTIUM B950</option>
            <option>Pentium G440</option>
            <option>Pentium G630</option>
</select>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="col-md-6" >
  <div class="box box-info">
    <div class="box-body">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
          <label for="txtcar">Generación:</label>
        <br>
        <select class="form-control" id="txt_genelap"  >
        <option>1</option>
        <option>2</option>
        <option>3</option>
        <option>4</option>
        <option>5</option>
        <option>6</option>
        <option>7</option>
        <option>8</option>
        <option>9</option>
        <option>10</option>
        <option>11</option>
            <option>12</option>
            <option>13</option>
            <option>14</option>
</select>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="col-md-6" >
  <div class="box box-info">
    <div class="box-body">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
          <label for="txtcar">RAM:</label>
        <br>
        <select class="form-control" id="txt_ramlaptop"  >
        <option>4GB</option>
            <option>6GB</option>
            <option>8GB</option>
            <option>10GB</option>
            <option>12GB</option>
            <option>14GB</option>
            <option>16GB</option>
            <option>24GB</option>
            <option>32GB</option>
            <option>48GB</option>
</select>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="col-md-6" >
  <div class="box box-info">
    <div class="box-body">
      <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="form-group">
          <label for="txtcar">Almacenamiento:</label>
        <br>
        <select class="form-control" id="txt_almlap"  >
        <option>240GB</option>
            <option>324GB</option>
            <option>500GB</option>
            <option>700GB</option>
            <option>1TB</option>
            <option>2TB</option>
            <option>3TB</option>
            <option>7TB</option>
</select>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Hostname:</label>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # Hostname" id="hostname" name="hostname" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>


            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Estado:</label>
                    <br>
                    <select  class="form-control" id="estado" name="estado"  readonly >
<option>Activo</option>
<option>Backup</option>
<option>Baja</option>
<option>Robado</option>
<option>Vendido</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>


            
            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Sistema Operativo:</label>
                    <br>
                    <select  class="form-control" id="solaptop" name="solaptop"   >
                    <option>Windows 11</option>
<option>Windows 10</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>

     
            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Tipo de Equipo:</label>
                    <br>
                    <select  class="form-control" id="tipoequipo"   >
                    <option>Laptop</option>
                    <option>Desktop</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>


     
            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">M. Office:</label>
                    <br>
                    <select  class="form-control" id="office"   >
                    <option>Licenciado</option>
                    <option>Crackeado</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Correo Lic.:</label>
                    <br>
                    <input type="text" class="form-control"  autocomplete="off" placeholder="Ingrese el correo asociado" id="correolic" name="correolic" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            

            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Windows:</label>
                    <br>
                    <select  class="form-control" id="windows" >
                    <option>Licenciado</option>
                    <option>Crackeado</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            

            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Departamento | Cuenta:</label>
                    <br>
                    <select  class="form-control" id="dptocuenta" name="dptocuenta"   >
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            
            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Área:</label>
                    <br>
                    <select  class="form-control" id="txt_area" name="txt_area" >
       
                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>





            <hr>
            <section class="col-md-12">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Responsable:</label>
                    <br>
                    <select  class="form-control" id="txt_responsable_lap" name="txt_responsable_lap"  readonly >

                    </select>
                    </div>
                  </div>
                </div>
              </div>
            </section>


            <section class="col-md-12">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                    <canvas id="canvas"></canvas>
                    <button type="button" id="btnLimpiar">Limpiar</button>
    <button  type="button" id="btnDescargar" style="display: none;">Descargar</button>
                    </div>
                  </div>
                </div>
              </div>
            </section>




            <input type="hidden" class="form-control" id="id_equipo_lap"  />

            <div >
            

        </div>
</div>
        <div class="modal-footer justify-content-between">
          <button type="button" id="btn_save_laptop"  style="color:white;background-color:#009A3F"  class="btn btn-outline-info btn-block btn-flat ">Registrar</button>
          <button type="button" id="btn_editar_laptop"  style="color:white;background-color:#009A3F;display:none"  class="btn btn-outline-info btn-block btn-flat btn_editar_equipo">Editar</button>
          <!--<i class="fas fa-save"></i>  -->
        </div>
      </div>


      <section class="col-md-12">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group" id="addimagenultima">
                  </div>
                  </div>
                </div>
              </div>
            </section>


    </form>

    <div class="card-footer">
      


    </div>
  </div>
</div>

</div>





            <!-- MODAL PARA CREAR celular-->
            <div class="modal fade" id="modal_crear_cel">

<div class="modal-dialog modal-lg centered">
  <div class="modal-content">

    <form id="registro_equipos_edit1">
      <div class="card card-primary card-outline">
        <div class="modal-header">
          <h3 class="card-title">
            <i class="fas fa-edit"></i>
            Crear Item
          </h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>


        </div>
        <div class="modal-body">
          <div class="form-group uk-text-center">

            <span style="color:#ff0000; font-size:12px;"> Todos los Campos Con (*) Son Obligatorios</span>

          </div>

          <div class="row">

            <!--  PRIMER DIV   -->
      
      <section class="col-md-3">
              <div class="box box-info">
                <div class="box-body">
                 <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Fecha de Compra:<span style="color:#ff0000;">*</span> </label>
                      <input type="date" id="fecha" name="fecha" class="form-control"
value="<?php echo  date('Y-m-d');?>"/>

<span class="help-block"></span>
                    </div>
                  </div>

                  

                </div>
              </div>
            </section>


               
            <section class="col-md-3">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Costo Compra:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el valor $" id="valorreclamo" name="valorreclamo" />
     </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>



            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>CECO:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <input type="text" class="form-control empleados" id="empleado"  name="empleado" required placeholder="Ingrese el CECO ">

                    </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>




            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Marca:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group" >
                      <select class="form-control" id="txt_zona" onchange="cargarmodelo(this.value)"  placeholder="Ingrese nombre de la empresa">
</select>
  </div>
                    </div>
                  </div>
                </div>
</div>
            </section>

        
            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Modelo:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group" >
                      <select class="form-control" id="txt_zona"  placeholder="Ingrese nombre de la empresa">
</select>
  </div>
                    </div>
                  </div>
                </div>
</div>
            </section>


            <section class="col-md-4">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                      <label>Serie:<span style="color:#ff0000;">*</span></label>
                      <div class="input-group date" >
                      <input type="text" class="form-control" id="mayordomo"  name="mayordomo"  autofocus  placeholder="Ingrese SERIAL NUMBER">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </section>


            <!--  TERCER DIV   -->
            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">MAC Wifi:</label><span style="color:#ff0000;">*</span>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # MAC" id="diagnostico" name="diagnostico" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">MAC Ethernet:</label><span style="color:#ff0000;">*Solo Laptops*</span>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # MAC" id="diagnostico" name="diagnostico" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>



            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">IMEI:</label>
                    <br>
                    <input type="text" class="form-control" required autofocus autocomplete="off" placeholder="Ingrese el # MAC" id="diagnostico" name="diagnostico" />
     <span class="help-block"></span>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">RAM:</label>
                    <br>
                    <select class="form-control" id="txt_ramcelular"  >
                        <option>4GB</option>
                        <option>6GB</option>
                        <option>8GB</option>
                        <option>10GB</option>
                        <option>12GB</option>
                        <option>14GB</option>
                        <option>16GB</option>
                        <option>24GB</option>
                        <option>32GB</option>
                        <option>48GB</option>
</select>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="col-md-6">
              <div class="box box-info">
                <div class="box-body">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                      <label for="txtcar">Almacenamiento:</label>
                    <br>
                    <select class="form-control" id="txt_ramcelular"  >
                        <option>64GB</option>
                        <option>128GB</option>
                        <option>256GB</option>
</select>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <div >

        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" id="btn_save_ordenx" class="btn btn-outline-info btn-block btn-flat add_tarea"><i class="fas fa-save"></i> Registrar</button>
        </div>
      </div>

    </form>

    <div class="card-footer">
      


    </div>
  </div>
</div>

</div>

