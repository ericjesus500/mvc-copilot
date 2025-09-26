<div class="card mt-4">
  <div class="card-header bg-primary text-white">
    <h4><i class="fas fa-sitemap"></i> Inspector Global del Sistema</h4>
    <p class="mb-0">Explora la arquitectura técnica completa del sistema</p>
  </div>

  <div class="card-body">
    <div class="mb-3">
      <strong>Clases Detectadas:</strong> <?= count($estructura['clases'] ?? []) ?><br>
      <strong>Métodos Mapeados:</strong> <?= array_sum(array_map(fn($c) => count($c), $estructura['metodos'] ?? [])) ?><br>
      <strong>Relaciones Encontradas:</strong> <?= count($estructura['relaciones'] ?? []) ?>
    </div>

    <div class="d-flex gap-2 flex-wrap">
      <a href="descargas/uml_diagrama.puml" class="btn btn-outline-success" download>
        <i class="fas fa-download"></i> Descargar UML (.puml)
      </a>

      <a href="descargas/estructura_inspector.json" class="btn btn-outline-info" download>
        <i class="fas fa-file-code"></i> Exportar JSON
      </a>

      <a href="https://www.plantuml.com/plantuml/uml/" target="_blank" class="btn btn-outline-dark">
        <i class="fas fa-external-link-alt"></i> Ver en PlantUML
      </a>
	  
	  <form method="POST" action="mantenimiento/inspector-global/regenerar">
        <button type="submit" class="btn btn-outline-warning">
          <i class="fas fa-sync-alt"></i> Regenerar Diagrama
        </button>
      </form>
	  
    </div>
  </div>

  <div class="card-footer text-muted">
    Última generación: <?= date('d-m-Y H:i') ?>
  </div>
</div>
