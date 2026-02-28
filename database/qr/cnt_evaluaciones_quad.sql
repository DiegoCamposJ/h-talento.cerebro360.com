update personas
set cnt_evaluaciones_quad = (select count(1) from evaluaciones eva where eva.herramienta_id=1 and eva.persona_id =  personas.id)
where id>0;