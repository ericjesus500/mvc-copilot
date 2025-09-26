<div class="col-12 col-md-6 col-lg-4">
	<label class="form-label">Tipo Documento</label>
	<select class="form-select" name="tipo_identificacion" required>
		<option value="">Seleccione tipo</option>
		<?php foreach ($tiposIdent as $tipo): ?>
			<option value="<?php echo $tipo['tipo_ident_id'] ?>"><?php echo htmlspecialchars($tipo['tipo_ident_nombre']) ?></option>
		<?php endforeach; ?>
	</select>
</div>