-- =====================================================================
--  Datos iniciales: contenido del sitio (extraído del sitio anterior),
--  ajustes, páginas legales y tienda de ejemplo.
--  Importar DESPUÉS de schema.sql.
--
--  IMPORTANTE: los productos con referencia "DEMO-" son de ejemplo.
--  Edita sus precios/fotos o elimínalos desde /admin/productos/.
-- =====================================================================

SET NAMES utf8mb4;

INSERT INTO settings (setting_key, setting_value) VALUES
('email', 'dranataliaelejalde@outlook.com'),
('contact_email', 'dranataliaelejalde@outlook.com'),
('orders_email', 'dranataliaelejalde@outlook.com'),
('offer_title_en', 'First-Time Offer!');

INSERT INTO treatment_categories (id, name, name_en, slug, description, description_en, icon, sort_order, is_active) VALUES
(1, 'Tratamientos faciales', 'Facial treatments', 'faciales', 'Armonización, inyectables y rejuvenecimiento facial: rosácea, acné, manchas y cicatrices.', 'Facial harmonization, injectables and facial rejuvenation: rosacea, acne, dark spots and scars.', 'elementor/thumbs/1-rdchr6al1d6tcbox7nwzpu4dswq8b1n7tn1fx8dbh8.png', 1, 1),
(2, 'Cuidado de la piel', 'Skin care', 'piel', 'Limpiezas profundas, peelings, despigmentación y protocolos para una piel sana y luminosa.', 'Deep cleansing, peels, depigmentation and protocols for healthy, radiant skin.', 'elementor/thumbs/5-1-rdchwu9k8ey1bpgn4m318wnepisvpd4yxolt29yvz0.png', 2, 1),
(3, 'Tratamientos capilares', 'Hair treatments', 'capilares', 'Prevención y tratamiento de la caída del cabello y fortalecimiento de la fibra capilar.', 'Prevention and treatment of hair loss and strengthening of the hair fiber.', 'elementor/thumbs/4-1-rdchww58m30lyxdwtmwadw6bwajm4rcflxws0tw3mk.png', 3, 1),
(4, 'Tratamientos corporales', 'Body treatments', 'corporales', 'Moldeamiento y reducción, celulitis, flacidez, fibrosis, glúteos y tonificación muscular.', 'Body contouring and reduction, cellulite, skin laxity, fibrosis, buttocks and muscle toning.', 'elementor/thumbs/2-1-rdchwzwldf5r9d8g7oisnv869u12zjrcygipxxqixo.png', 4, 1),
(5, 'Rejuvenecimiento íntimo y postparto', 'Intimate rejuvenation & postpartum', 'intimo', 'Rejuvenecimiento vaginal y vulvar, incontinencia urinaria, despigmentación íntima y recuperación postparto.', 'Vaginal and vulvar rejuvenation, urinary incontinence, intimate depigmentation and postpartum recovery.', 'elementor/thumbs/6-1-rdchwsdvuqvgohjdfl9s3x4hir259yxi9fau3q1obg.png', 5, 1),
(6, 'Láser y tecnología', 'Laser & technology', 'laser', 'Depilación láser de alta potencia, láser CO2, ND YAG, IPL, lipólisis láser y retiro de lesiones.', 'High-power laser hair removal, CO2 laser, ND YAG, IPL, laser lipolysis and lesion removal.', 'elementor/thumbs/3-1-rdchwy0wzr36m5b6inpjivp932ack5jwa77qzdtba4.png', 6, 1),
(7, 'Bienestar y medicina integral', 'Wellness & integrative medicine', 'bienestar', 'Sueroterapia, tratamiento metabólico y terapia neural para tu bienestar integral.', 'IV therapy, metabolic treatment and neural therapy for your overall well-being.', NULL, 7, 1);

INSERT INTO treatments (id, category_id, slug, title, card_title, excerpt, image, intro_html, body_html, for_women, for_men, has_page, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, title_en, card_title_en, excerpt_en, intro_html_en, body_html_en, seo_title_en, meta_description_en) VALUES
(1, 1, 'armonizacion-facial', 'Armonización Facial', NULL, 'La armonización facial es un procedimiento mediante el que estudiamos el rostro en su conjunto con el objetivo de mejorar su simetría y adelantarnos al envejecimiento. Esta forma integral de abordar los signos de la…', '2025/01/ARMONIZACION-FACIAL-RIONEGRO--683x1024.jpg', '<p>La armonización facial es un procedimiento mediante el que estudiamos el rostro en su conjunto con el objetivo de mejorar su simetría y adelantarnos al envejecimiento. Esta forma integral de abordar los signos de la edad ha demostrado unos resultados más naturales que con simples retoques aislados.</p>
<p>La armonización facial garantiza un resultado individualizado para cada persona; los rasgos del rostro de cada paciente son considerados y respetados, asegurando un resultado mucho más natural. Los rellenos realizados con esta técnica proporcionarán un efecto lifting sin ningún tipo de intervención quirúrgica y también la corrección de arrugas y otros signos de la edad. Los resultados son rápidamente visibles, con mínimos efectos secundarios y apenas molestias en el momento de la aplicación.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>perdida de volumen </li><li>envejecimiento </li><li>perdida de luminosidad y vitalidad e la piel </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Se recomienda evitar tomar aspirina,</li><li>medicamentos anticoagulantes y antiinflamatorios durante la semana previa a la realización del tratamiento</li><li>no aplicar ningún tipo de cremas de en rostro en día del tratamiento</li></ul>
<p><strong>DURACIÓN: </strong></p>
<p>depende del tratamiento a realizar </p>
<p><strong>DOLOR:</strong></p>
<p>depende del tratamiento a realizar </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia</li><li>Enfermedades autoinmunes o inflamatorias</li><li>Enfermedades cutáneas activas</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar la exposición al sol </li><li>Evitar exposición temperaturas durante la primera semana</li><li>Evitar el ejercicio intenso durante las primeras 24horas </li><li>No dormir sobre las áreas inyectadas </li><li>No aplicar ningún tipo de cremas no autorizadas por la doctora </li><li>En caso de dolor extremo, morado muy oscuro o zonas muy blancas avisar a la doctora </li><li>En caso de tratamientos para la piel con láser aplicar cicatrizante e hidratante recomendado por la doctora</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Hinchazón</li><li>Enrojecimiento </li><li>Hematomas</li><li>Ardor </li></ul>', 1, 0, 1, 1, 1, 10, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Harmonization', NULL, 'Facial harmonization is a procedure in which we assess the face as a whole with the goal of improving its symmetry and getting ahead of aging. This comprehensive approach to addressing the signs of…', '<p>Facial harmonization is a procedure in which we assess the face as a whole with the goal of improving its symmetry and getting ahead of aging. This comprehensive approach to addressing the signs of aging has been shown to deliver more natural results than simple isolated touch-ups.</p>
<p>Facial harmonization ensures an individualized result for each person; each patient''s facial features are taken into account and respected, ensuring a much more natural result. Fillers performed with this technique provide a lifting effect without any kind of surgery, as well as correcting wrinkles and other signs of aging. Results are visible quickly, with minimal side effects and very little discomfort during application.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Volume loss</li><li>Aging</li><li>Loss of skin radiance and vitality</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>It is recommended to avoid taking aspirin,</li><li>anticoagulant and anti-inflammatory medications during the week before the treatment</li><li>Do not apply any creams to your face on the day of the treatment</li></ul>
<p><strong>DURATION: </strong></p>
<p>Depends on the treatment to be performed</p>
<p><strong>PAIN:</strong></p>
<p>Depends on the treatment to be performed</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding</li><li>Autoimmune or inflammatory diseases</li><li>Active skin conditions</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid sun exposure</li><li>Avoid exposure to extreme temperatures during the first week</li><li>Avoid strenuous exercise during the first 24 hours</li><li>Do not sleep on the injected areas</li><li>Do not apply any creams not approved by the doctor</li><li>If you experience extreme pain, very dark bruising, or very white areas, notify the doctor</li><li>For laser skin treatments, apply the healing ointment and moisturizer recommended by the doctor</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Redness</li><li>Bruising</li><li>Burning sensation</li></ul>', NULL, NULL),
(2, 1, 'toxina-botulinica-botox', 'Toxina Botulínica - Botox', 'Toxina Botulínica - Botox', 'Su uso más común es la inyección en cantidades minúsculas en puntos estratégicos de la cara para tratar y minimizar los surcos y arrugas de expresión. También está indicado su uso para tratar la sudoración excesiva o…', '2025/01/TOXINA-BOTULINICA-BOTOX-RIONEGRO-1024x683.jpg', '<p>Su uso más común es la inyección en cantidades minúsculas en puntos estratégicos de la cara para tratar y minimizar los surcos y arrugas de expresión.</p>
<p>También está indicado su uso para tratar la sudoración excesiva o hiperhidrosis y bruxismo.</p>', '<p><strong>TRATAMIENTO PARA ARRUGAS FINAS </strong></p>
<p>La toxina botulínica actúa disminuyendo la contracción de los músculos faciales temporalmente, dejando la piel tersa y tonificada, corrigiendo las <a href="https://www.topdoctors.es/diccionario-medico/arrugas">arrugas</a> y previniendo su progresión. Las inyecciones de toxina botulínica debilitan y paralizan determinados músculos, bloqueando algunos nervios.</p>
<p>Los efectos de la inyección no son inmediatos, se empiezan a revelar una vez transcurridos ocho a trece días, dependiendo de cada paciente. Los resultados son altamente satisfactorios.</p>
<p>Además, según el paciente el efecto de la toxina botulínica puede durar entre tres y cuatro meses, por lo que, para mantenerlo, se deberán realizar tratamientos de recordatorio.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>disminuir la tensión y relajar los músculos que nos generan las arrugas faciales.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona </li></ul>
<ul><li>No acostarse en las próximas 4 horas después de la aplicación </li></ul>
<ul><li>No realizar ejercicio físico intenso </li></ul>
<ul><li>Evitar gesticulación brusca</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li></ul>
<p><strong>TRATAMIENTO DE BRUXISMO </strong></p>
<p>El bruxismo es un hábito involuntario que provoca que las personas aprieten y contraigan la mandíbula fuertemente, haciendo rechinar los dientes sin ningún objetivo funcional.</p>
<p>El tratamiento para el bruxismo con bótox consiste en la infiltración de toxina botulínica en los músculos maseteros con el objetivo de relajarlos y poder eliminar la fuerza excesiva que realizan a diario.</p>
<p>Es un tratamiento ambulatorio y poco invasivo. El paciente será sometido a una evaluación estética integral, donde la doctora Natalia Elejalde evaluarán su caso y estimarán cuántas unidades de bótox se utilizarán según sus necesidades.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>disminuir la tensión y relajar los músculos maseteros cuando existe bruxismo.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10 </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona </li></ul>
<ul><li>No acostarse en las próximas 4 horas después de la aplicación </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li></ul>
<p><strong>TRATAMIENTO PARA HIPERHIDROSIS </strong></p>
<p>La toxina botulínica para la hiperhidrosis tiene una alta efectividad en todos los casos.</p>
<p>El tratamiento de la hiperhidrosis con toxina botulínica tiene una duración de entre 4 y 6 meses. Este periodo de tiempo depende en gran medida de dos factores: el primero, por supuesto, de la propia persona y su adaptación al tratamiento; el segundo de si estamos hablando de una primera sesión o el paciente ya se ha realizado el tratamiento en alguna ocasión. La toxina botulínica tiene un efecto más duradero conforme más se aplica.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>disminuir la sudoración excesiva en axilas y palmas de la mano </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 min </p>
<p><strong>DOLOR: </strong>3/10 </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li><li>Hipersensibilidad a la toxina </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona </li></ul>
<ul><li>No acostarse en las próximas 4 horas después de la aplicación </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li><li>Picor</li></ul>', 1, 0, 1, 1, 1, 20, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Botulinum Toxin - Botox', 'Botulinum Toxin - Botox', 'Its most common use is injection in tiny amounts at strategic points on the face to treat and minimize expression lines and wrinkles. It is also indicated for treating excessive sweating or…', '<p>Its most common use is injection in tiny amounts at strategic points on the face to treat and minimize expression lines and wrinkles.</p>
<p>It is also indicated for treating excessive sweating (hyperhidrosis) and bruxism.</p>', '<p><strong>TREATMENT FOR FINE WRINKLES</strong></p>
<p>Botulinum toxin works by temporarily reducing the contraction of the facial muscles, leaving the skin smooth and toned, correcting <a href="https://www.topdoctors.es/diccionario-medico/arrugas">wrinkles</a> and preventing them from progressing. Botulinum toxin injections weaken and paralyze specific muscles by blocking certain nerves.</p>
<p>The effects of the injection are not immediate; they begin to show after eight to thirteen days, depending on the patient. Results are highly satisfactory.</p>
<p>In addition, depending on the patient, the effect of botulinum toxin can last between three and four months, so touch-up treatments will be needed to maintain it.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>To reduce tension and relax the muscles that cause facial wrinkles.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>No sports for 24 hours after the application</li></ul>
<ul><li>Avoid the sun</li></ul>
<ul><li>Do not touch or massage the area</li></ul>
<ul><li>Do not lie down for 4 hours after the application</li></ul>
<ul><li>No strenuous physical exercise</li></ul>
<ul><li>Avoid exaggerated facial expressions</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>
<p><strong>BRUXISM TREATMENT</strong></p>
<p>Bruxism is an involuntary habit that causes people to clench and tighten their jaw forcefully, grinding their teeth with no functional purpose.</p>
<p>Bruxism treatment with Botox consists of injecting botulinum toxin into the masseter muscles in order to relax them and eliminate the excessive force they exert every day.</p>
<p>It is an outpatient, minimally invasive treatment. The patient will undergo a comprehensive aesthetic evaluation, in which Dr. Natalia Elejalde will assess the case and estimate how many units of Botox will be needed according to the patient''s needs.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>To reduce tension and relax the masseter muscles when bruxism is present.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>No sports for 24 hours after the application</li></ul>
<ul><li>Avoid the sun</li></ul>
<ul><li>Do not touch or massage the area</li></ul>
<ul><li>Do not lie down for 4 hours after the application</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>
<p><strong>HYPERHIDROSIS TREATMENT</strong></p>
<p>Botulinum toxin for hyperhidrosis is highly effective in all cases.</p>
<p>Hyperhidrosis treatment with botulinum toxin lasts between 4 and 6 months. This period depends largely on two factors: first, of course, on the person and how they respond to the treatment; second, on whether it is a first session or the patient has had the treatment before. Botulinum toxin has a longer-lasting effect the more it is applied.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>To reduce excessive sweating of the underarms and the palms of the hands</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any creams applied to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 min</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li><li>Hypersensitivity to the toxin</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>No sports for 24 hours after the application</li></ul>
<ul><li>Avoid the sun</li></ul>
<ul><li>Do not touch or massage the area</li></ul>
<ul><li>Do not lie down for 4 hours after the application</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li><li>Itching</li></ul>', NULL, NULL),
(3, 1, 'rejuvenecimiento-facial-con-hilos', 'Rejuvenecimiento Facial con Hilos', NULL, 'Tratamiento estético no quirúrgico que redefine el contorno del rostro, mejora la firmeza de la piel y estimula la producción de colágeno. Mediante hilos reabsorbibles, se logra un efecto lifting natural, inmediato y…', '2025/01/HILOS-TENSORES-RIONEGRO-683x1024.jpg', '<p>Tratamiento estético no quirúrgico que redefine el contorno del rostro, mejora la firmeza de la piel y estimula la producción de colágeno. Mediante hilos reabsorbibles, se logra un efecto lifting natural, inmediato y progresivo, sin necesidad de cirugía ni largos tiempos de recuperación.</p>', '<p><strong>HILOS TENSORES</strong></p>
<p>Los Hilos Tensores son una de las técnicas de medicina estética más efectivas para rejuvenecer el rostro. Creando una pequeña sensación de tensión en la piel, el paciente podrá eliminar arrugas, mejorar la flacidez facial tan frecuente con el paso de los años y activar la producción natural de colágeno y elastina. Considerado por la medicina como el lifting facial sin cirugía<strong>.</strong></p>
<p>El número de hilos que se requieren para cada caso varía según el tipo de piel y la afección que se quiera tratar. Los hilos tensores pueden ser utilizados tanto en el rostro como en la zona corporal y dependiendo de su uso tendrán una longitud variable.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Paciente con flacidez fácil.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tomar alcohol 2 días antes del procedimiento </li><li>Asistir sin maquillaje ni cremas aplicadas en el rostro a la cita</li></ul>
<p><strong>DURACIÓN: </strong>Aproximadamente 40 min </p>
<p><strong>DOLOR: </strong>4/10 anestesia topica </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Mujeres embarazadas o lactantes</li><li>Personas con enfermedades inmunológicas</li><li>Diabetes no controlada</li><li>Alergia a sutura</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar ejercicio intenso </li><li>Evitar exponerse al sol </li><li>No frotar ni tocar la zona tratada </li><li>Evitar dormir boca abajo</li><li>Evitar el consumo de alcohol</li><li>Evitar masticar abriendo la boca</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Hematomas </li><li>Dolor</li><li>Rechazo del hilo </li><li>Inflamación</li></ul>
<p><strong>HILOS DE COLÁGENO </strong></p>
<p>Es un tratamiento estético donde se utilizan hilos reabsorbibles para mejorar la firmeza y la estructura de la piel. Estos hilos están hechos de un material biocompatible, ácido proliláctico y se insertan debajo de la piel para estimular la producción de colágeno y mejorar la elasticidad facial. Es procedimiento mínimamente invasivo que puede ayudar a reducir la flacidez y mejorar el contorno facial, aunque los resultados pueden variar según la persona y el tipo de hilo utilizado </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Mejorar la estimulación de colágeno y elastina en a piel </li></ul>
<ul><li>Reducir la flacidez facial</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No aplicar ningún tipo de cremas o maquillaje en el rostro el día del procedimiento </li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia topica </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>embarazo o lactancia </li></ul>
<ul><li>infecciones activas </li></ul>
<ul><li>piel sensible </li></ul>
<ul><li>trastornos de coagulación</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar manipular la zona tratada</li></ul>
<ul><li>Evitar el ejercicio intenso </li></ul>
<ul><li>No exponerse al sol </li></ul>
<ul><li>Seguir indicaciones médicas</li></ul>
<ul><li>En caso de dolor extremo avisar al médico</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación </li></ul>
<ul><li>Enrojecimiento</li></ul>
<ul><li>Sensibilidad o dolor </li></ul>
<ul><li>Hematomas</li></ul>
<ul><li>Irregularidad facial temporal</li></ul>
<ul><li>Picazón </li></ul>
<ul><li>Alergias a la sutura </li></ul>', 1, 0, 1, 1, 1, 30, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Rejuvenation with Threads', NULL, 'A non-surgical aesthetic treatment that redefines the facial contour, improves skin firmness, and stimulates collagen production. Absorbable threads create a natural, immediate, and…', '<p>A non-surgical aesthetic treatment that redefines the facial contour, improves skin firmness, and stimulates collagen production. Absorbable threads create a natural, immediate, and progressive lifting effect, without the need for surgery or long recovery times.</p>', '<p><strong>THREAD LIFT</strong></p>
<p>A thread lift is one of the most effective aesthetic medicine techniques for rejuvenating the face. By creating a slight sensation of tension in the skin, it allows the patient to eliminate wrinkles, improve the facial skin laxity that is so common with the passing years, and activate the natural production of collagen and elastin. In medicine, it is considered a facelift without surgery<strong>.</strong></p>
<p>The number of threads required in each case varies depending on the skin type and the condition to be treated. Lifting threads can be used on both the face and the body, and their length will vary depending on their use.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with facial skin laxity.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not drink alcohol for 2 days before the procedure</li><li>Come to your appointment without makeup or creams on your face</li></ul>
<p><strong>DURATION: </strong>Approximately 40 min</p>
<p><strong>PAIN: </strong>4/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnant or breastfeeding women</li><li>People with immune disorders</li><li>Uncontrolled diabetes</li><li>Allergy to suture material</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid strenuous exercise</li><li>Avoid sun exposure</li><li>Do not rub or touch the treated area</li><li>Avoid sleeping face down</li><li>Avoid drinking alcohol</li><li>Avoid opening your mouth wide when chewing</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Bruising</li><li>Pain</li><li>Thread rejection</li><li>Swelling</li></ul>
<p><strong>COLLAGEN THREADS</strong></p>
<p>This is an aesthetic treatment that uses absorbable threads to improve the firmness and structure of the skin. These threads are made of a biocompatible material, polylactic acid, and are inserted under the skin to stimulate collagen production and improve facial elasticity. It is a minimally invasive procedure that can help reduce skin laxity and improve the facial contour, although results may vary depending on the person and the type of thread used.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Enhance collagen and elastin stimulation in the skin</li></ul>
<ul><li>Reduce facial skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not apply any creams or makeup to your face on the day of the procedure</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy or breastfeeding</li></ul>
<ul><li>Active infections</li></ul>
<ul><li>Sensitive skin</li></ul>
<ul><li>Clotting disorders</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid handling the treated area</li></ul>
<ul><li>Avoid strenuous exercise</li></ul>
<ul><li>Avoid sun exposure</li></ul>
<ul><li>Follow medical instructions</li></ul>
<ul><li>If you experience extreme pain, notify your doctor</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li></ul>
<ul><li>Redness</li></ul>
<ul><li>Tenderness or pain</li></ul>
<ul><li>Bruising</li></ul>
<ul><li>Temporary facial irregularity</li></ul>
<ul><li>Itching</li></ul>
<ul><li>Allergy to suture material</li></ul>', NULL, NULL),
(4, 1, 'tratamientos-de-tercio-superior-o-frente', 'Tratamientos de Tercio Superior o Frente', 'Tratamientos de Frente', 'Procedimientos estéticos diseñados para suavizar líneas de expresión, elevar las cejas y rejuvenecer la mirada. Se utilizan técnicas como la aplicación de toxina botulínica (Botox®), hilos tensores o bioestimulación…', '2025/01/TRATAMIENTO-FRENTE-RIONEGRO-1024x683.jpg', '<p>Procedimientos estéticos diseñados para suavizar líneas de expresión, elevar las cejas y rejuvenecer la mirada. Se utilizan técnicas como la aplicación de toxina botulínica (Botox®), hilos tensores o bioestimulación para lograr un aspecto más descansado, armónico y natural en la parte superior del rostro.</p>', '<p><strong>HILOS CEJAS O FOXY EYES </strong></p>
<p>Los hilos tensores de cejas son una opción muy popular en el ámbito de la estética facial para levantar y reafirmar las cejas, mejorando así la apariencia del área de los ojos y del rosto en general.</p>
<p>Los hilos tensores para las cejas son hilos reabsorbibles hechos de materiales biocompatibles, como el ácido poliláctico o polidioxanona. Se utilizan para crear un efecto lifting en las cejas al estimular la producción de colágeno y proporcionar soporte estructural</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Levantar y reafirmar las cejas</li></ul>
<ul><li>Mejorar la apariencia del área de los ojos </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener aplicado ninguna tipo de crema ni maquillaje en el rostro en día del procedimiento </li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>5/10 anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo o lactancia </li></ul>
<ul><li>Sensibilidad </li><li>Alergia a la sutura </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar manipular la zona </li></ul>
<ul><li>Evitar el uso de maquillajes y cremas no indicadas por la doctora </li></ul>
<ul><li>No exponerse al sol</li></ul>
<ul><li>No realizar ejercicio excesivo </li></ul>
<ul><li>Seguir indicaciones médicas </li></ul>
<p><strong>EFECTOS SECUNDARIOS: </strong></p>
<ul><li>Inflamación</li></ul>
<ul><li>Hematoma</li></ul>
<ul><li>Sensibilidad o dolor en la zona tratada </li></ul>
<p><strong>RELLENO DE TEMPORALES </strong></p>
<p>La fosa temporal, situada a ambos lados y un poco por encima de los ojos, es una de las primeras áreas en mostrar signos de envejecimiento en el rostro, esta zona tiende a hundirse y arrugarse como consecuencia directa de los movimientos repetitivos que hacemos con los ojos y la pérdida progresiva de grasa.</p>
<p>El relleno de ácido hialurónico aplicado en la fosa temporal, permite lograr revoluminizar la concavidad que se forma como consecuencia de la pérdida de volumen y así, rejuvenecer el óvalo facial dando una expresión más fresca y juvenil, permitiendo además corregir las líneas expresivas y arrugas en el lugar y dar un ligero efecto lift en la ceja</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Perdida de volumen en las fosas temporales </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión </li></ul>
<p><strong>DURACIÓN:</strong> 25 minutos</p>
<p><strong>DOLOR:</strong> Dolor 3/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias </li></ul>
<p><strong>CUIDADOS POSTERIORES: </strong></p>
<ul><li>No usar accesorios que hagan presión en los sitios de punción como: cascos, gorros, sombreros, o balacas</li><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas </li></ul>
<p><strong>EFECTOS SECUDARIOS:</strong> </p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Puede producirse alguna asimetría en la cara ya que la base del propio rostro es asimétrico.</li></ul>
<p><strong>TRATAMIENTO PARA ARRUGAS FINAS CON BOTOX</strong></p>
<p>La toxina botulínica actúa disminuyendo la contracción de los músculos faciales temporalmente, dejando la piel tersa y tonificada, corrigiendo las <a href="https://www.topdoctors.es/diccionario-medico/arrugas">arrugas</a> y previniendo su progresión. Las inyecciones de toxina botulínica debilitan y paralizan determinados músculos, bloqueando algunos nervios.</p>
<p>Los efectos de la inyección no son inmediatos, se empiezan a revelar una vez transcurridos ocho a trece días, dependiendo de cada paciente. Los resultados son altamente satisfactorios.</p>
<p>Además, según el paciente el efecto de la toxina botulínica puede durar entre tres y cuatro meses, por lo que, para mantenerlo, se deberán realizar tratamientos de recordatorio.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>disminuir la tensión y relajar los músculos que nos generan las arrugas faciales.</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona </li></ul>
<ul><li>No acostarse en las próximas 4 horas después de la aplicación </li></ul>
<ul><li>No realizar ejercicio físico intenso </li></ul>
<ul><li>Evitar gesticulación brusca</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li></ul>', 1, 0, 1, 0, 1, 40, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Upper Face and Forehead Treatments', 'Forehead Treatments', 'Aesthetic procedures designed to soften expression lines, lift the eyebrows, and rejuvenate the eye area. Techniques such as botulinum toxin (Botox®), thread lifts, or biostimulation are used…', '<p>Aesthetic procedures designed to soften expression lines, lift the eyebrows, and rejuvenate the eye area. Techniques such as botulinum toxin (Botox®), thread lifts, or biostimulation are used to achieve a more rested, balanced, and natural look in the upper part of the face.</p>', '<p><strong>BROW THREAD LIFT OR FOXY EYES</strong></p>
<p>Brow lifting threads are a very popular option in facial aesthetics to lift and firm the eyebrows, improving the appearance of the eye area and the face in general.</p>
<p>Brow lifting threads are absorbable threads made of biocompatible materials, such as polylactic acid or polydioxanone. They are used to create a lifting effect on the eyebrows by stimulating collagen production and providing structural support</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Lift and firm the eyebrows</li></ul>
<ul><li>Improve the appearance of the eye area</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any cream or makeup on your face on the day of the procedure</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>5/10, with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy or breastfeeding</li></ul>
<ul><li>Sensitivity</li><li>Allergy to suture material</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid handling the area</li></ul>
<ul><li>Avoid using makeup and creams not recommended by the doctor</li></ul>
<ul><li>Avoid sun exposure</li></ul>
<ul><li>Avoid excessive exercise</li></ul>
<ul><li>Follow medical instructions</li></ul>
<p><strong>SIDE EFFECTS: </strong></p>
<ul><li>Swelling</li></ul>
<ul><li>Bruising</li></ul>
<ul><li>Tenderness or pain in the treated area</li></ul>
<p><strong>TEMPLE FILLER</strong></p>
<p>The temporal fossa, located on both sides of the head and slightly above the eyes, is one of the first areas of the face to show signs of aging; this area tends to become hollow and wrinkled as a direct result of the repetitive movements we make with our eyes and the progressive loss of fat.</p>
<p>Hyaluronic acid filler applied to the temporal fossa restores volume to the hollow that forms as a result of volume loss, rejuvenating the facial oval and giving a fresher, more youthful expression, while also correcting expression lines and wrinkles in the area and providing a slight brow-lift effect</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Volume loss in the temples</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION:</strong> 25 minutes</p>
<p><strong>PAIN:</strong> 3/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergies</li></ul>
<p><strong>AFTERCARE: </strong></p>
<ul><li>Do not wear accessories that put pressure on the injection sites, such as helmets, caps, hats, or headbands</li><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately</li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours</li></ul>
<p><strong>SIDE EFFECTS:</strong> </p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li></ul>
<p><strong>BOTOX TREATMENT FOR FINE WRINKLES</strong></p>
<p>Botulinum toxin works by temporarily reducing the contraction of the facial muscles, leaving the skin smooth and toned, correcting <a href="https://www.topdoctors.es/diccionario-medico/arrugas">wrinkles</a> and preventing them from progressing. Botulinum toxin injections weaken and paralyze specific muscles by blocking certain nerves.</p>
<p>The effects of the injection are not immediate; they begin to show after eight to thirteen days, depending on the patient. Results are highly satisfactory.</p>
<p>In addition, depending on the patient, the effect of botulinum toxin can last between three and four months, so touch-up treatments will be needed to maintain it.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>To reduce tension and relax the muscles that cause facial wrinkles.</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>No sports for 24 hours after the application</li></ul>
<ul><li>Avoid the sun</li></ul>
<ul><li>Do not touch or massage the area</li></ul>
<ul><li>Do not lie down for 4 hours after the application</li></ul>
<ul><li>No strenuous physical exercise</li></ul>
<ul><li>Avoid exaggerated facial expressions</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>', NULL, NULL),
(5, 1, 'tratamiento-de-parpados-caidos-o-blefarotopsis', 'Tratamiento de Párpados Caídos o Blefaroptosis', 'Tratamiento de Párpados Caídos', 'Procedimiento estético y funcional que corrige la caída del párpado superior, mejorando la apertura ocular y rejuveneciendo la mirada. Puede realizarse mediante técnicas no quirúrgicas como la aplicación de toxina…', '2025/01/TRATAMIENTO-PARPADOS-CAIDOS-RIONEGRO-683x1024.jpg', '<p>Procedimiento estético y funcional que corrige la caída del párpado superior, mejorando la apertura ocular y rejuveneciendo la mirada. Puede realizarse mediante técnicas no quirúrgicas como la aplicación de toxina botulínica o hilos tensores, o mediante cirugía (blefaroplastia), según el grado de caída y las necesidades del paciente.</p>', '<p><strong>TRATAMIENTO CON LÁSER CO2 </strong></p>
<p>Consiste en una técnica no quirúrgica que utiliza un láser para corregir los párpados caídos y rejuvenecer la apariencia de los ojos. Mejora el aspecto de la piel, elimina manchas, exceso de piel y arrugas. Es excelente como primera opción para tratar por primera vez los párpados caídos. Y hay que tener en cuenta que también habrá que valorar la edad del paciente y la cantidad de piel excedente. </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>La blefaroplastia no quirúrgica estaría indicada para aquellas personas que presentan piel sobrante en los párpados en diferentes situaciones:</li><li>Párpado superior con exceso de piel que envejece la mirada</li><li>Bolsas en párpado inferior que no sean de grasa</li><li>Líneas de deshidratación en la piel del párpado inferior</li><li>Arrugas perioculares, “patas de gallo”</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No consumir alcohol 2 días antes del procedimiento</li><li>Asistir sin maquillaje a la cita</li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>5/10 anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes con marcapasos </li><li>Cardiacos</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades en la piel </li><li>Pacientes alérgicos al acero quirúrgico </li><li>Embarazo y lactancia </li><li>Hipersensibilidad en la piel</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No use maquillaje sobre la zona tratada hasta que esté completamente sana</li><li>Evite exponer la zona tratada al sol hasta que haya cicatrizado por completo</li><li>hidratar el área tratada</li><li>aplicar cicatrizante indicado por la doctora 5 días después del tratamiento </li><li>no aplicar ninguna crema que no sea autilizada por la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Infamación </li><li>Edema </li><li>Morados </li><li>Dolor leve </li></ul>
<p><strong>TRATAMIENTO DE PARPADOS CON PLASMAGE</strong></p>
<p>Es una técnica no invasiva que produce una quemadura superficial y controlada en cada área de disparo, provocando una retracción de la piel en la zona con la consiguiente mejoría en la elasticidad, textura y laxitud del párpado.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Tratar el exceso de piel en parpados superiores</li><li>Reducción de arrugas finas alrededor de los ojos </li><li>Mejora la flacidez de la piel de los parpados </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No aplicar ningún tipo de cremas al momento de la sesión </li><li>No consumir alcohol 2 días antes del procedimiento</li><li>No realizar otros tratamientos en la misma zona </li><li>Evitar el consumo de anticoagulantes </li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>5/10 anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Infecciones activas en la zona del tratamiento </li><li>Enfermedades de la piel </li><li>Embarazo y lactancia </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar exposición al sol directa </li><li>Evitar el uso de productos que puedan irritar la piel </li><li>No maquillar la zona </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación</li><li>Enrojecimiento</li><li>Pequeñas costras que desaparecen en pocos días</li></ul>', 1, 0, 1, 0, 1, 50, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Droopy Eyelid or Blepharoptosis Treatment', 'Droopy Eyelid Treatment', 'An aesthetic and functional procedure that corrects drooping of the upper eyelid, improving eye opening and rejuvenating the eye area. It can be performed with non-surgical techniques such as botulinum toxin…', '<p>An aesthetic and functional procedure that corrects drooping of the upper eyelid, improving eye opening and rejuvenating the eye area. It can be performed with non-surgical techniques such as botulinum toxin or thread lifts, or through surgery (blepharoplasty), depending on the degree of drooping and the patient''s needs.</p>', '<p><strong>CO2 LASER TREATMENT</strong></p>
<p>This is a non-surgical technique that uses a laser to correct droopy eyelids and rejuvenate the appearance of the eyes. It improves the appearance of the skin and removes spots, excess skin, and wrinkles. It is an excellent first option for treating droopy eyelids for the first time. Keep in mind that the patient''s age and the amount of excess skin will also need to be assessed.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Non-surgical blepharoplasty is indicated for people who have excess eyelid skin in different situations:</li><li>Upper eyelid with excess skin that makes the eyes look older</li><li>Lower eyelid bags that are not caused by fat</li><li>Dehydration lines in the skin of the lower eyelid</li><li>Periocular wrinkles, “crow''s feet”</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not drink alcohol for 2 days before the procedure</li><li>Come to your appointment without makeup</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>5/10, with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients with pacemakers</li><li>Heart patients</li><li>History of cancer</li><li>Patients with skin infections or skin diseases</li><li>Patients allergic to surgical steel</li><li>Pregnancy and breastfeeding</li><li>Skin hypersensitivity</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not wear makeup on the treated area until it has fully healed</li><li>Avoid exposing the treated area to the sun until it has completely healed</li><li>Moisturize the treated area</li><li>Apply the healing ointment prescribed by the doctor 5 days after the treatment</li><li>Do not apply any cream that has not been authorized by the doctor</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Inflammation</li><li>Edema</li><li>Bruising</li><li>Mild pain</li></ul>
<p><strong>EYELID TREATMENT WITH PLASMAGE</strong></p>
<p>This is a non-invasive technique that produces a superficial, controlled burn at each pulse point, causing the skin in the area to retract, with a resulting improvement in the elasticity, texture, and laxity of the eyelid.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Treat excess skin on the upper eyelids</li><li>Reduce fine wrinkles around the eyes</li><li>Improve skin laxity of the eyelids</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied at the time of the session</li><li>Do not drink alcohol for 2 days before the procedure</li><li>Do not undergo other treatments in the same area</li><li>Avoid taking anticoagulants</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>5/10, with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active infections in the treatment area</li><li>Skin diseases</li><li>Pregnancy and breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid direct sun exposure</li><li>Avoid using products that may irritate the skin</li><li>Do not apply makeup to the area</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Redness</li><li>Small scabs that disappear within a few days</li></ul>', NULL, NULL),
(6, 1, 'relleno-de-ojeras', 'Relleno de Ojeras', NULL, 'El Tratamiento de las Ojeras con Ácido Hialurónico se ha convertido en un tratamiento cada vez más solicitado. Se llama Ojeras “Hundidas” o Valle de Lágrimas se debe a una pérdida de volumen en el surco de la ojera,…', '2025/01/TRATAMIENTO-OJERAS-RIONEGRO-683x1024.jpg', '<p>El Tratamiento de las Ojeras con Ácido Hialurónico se ha convertido en un tratamiento cada vez más solicitado. Se llama Ojeras “Hundidas” o Valle de Lágrimas se debe a una pérdida de volumen en el surco de la ojera, que hace que ésta sea más pronunciada y tenga una apariencia cansada.</p>
<p>El Ácido Hialurónico es una gran opción para el tratamiento de las ojeras hundidas. El procedimiento consiste en inyectar el producto en la zona del surco lagrimal; es decir, debajo de la dermis y músculo, provocando un efecto de levantamiento. La profundidad de inyección es importante, pues evitará nódulos visibles, conseguirá un resultado uniforme, y la coloración oscura de las ojeras mejorará mucho.</p>
<p>El procedimiento es reversible. Si el paciente no está a gusto o contento con el resultado se puede aplicar una sustancia que disuelve el ácido hialurónico en el plazo de horas, volviendo a su situación inicial sin problemas o efectos adversos.</p>', '<p><strong>INDICACIONES: </strong></p>
<ul><li>Perdida de volumen en ojeras (ojeras hundidas) </li><li>Pacientes que refieren verse con apariencia cansada en ojeras </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias al medicamento </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas </li></ul>
<p><strong>EFECTOS SECUNDARIOS: </strong></p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li></ul>', 1, 0, 1, 0, 1, 60, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Under-Eye Filler', NULL, 'Under-eye treatment with hyaluronic acid has become an increasingly requested treatment. So-called “sunken” under-eyes, or tear trough hollows, are caused by a loss of volume in the under-eye groove,…', '<p>Under-eye treatment with hyaluronic acid has become an increasingly requested treatment. So-called “sunken” under-eyes, or tear trough hollows, are caused by a loss of volume in the under-eye groove, which makes the under-eye area more pronounced and gives it a tired appearance.</p>
<p>Hyaluronic acid is a great option for treating sunken under-eyes. The procedure consists of injecting the product into the tear trough area, that is, beneath the dermis and muscle, creating a lifting effect. The injection depth is important, as it prevents visible nodules, achieves an even result, and greatly improves the dark coloring of the under-eye area.</p>
<p>The procedure is reversible. If the patient is not comfortable or happy with the result, a substance that dissolves hyaluronic acid within hours can be applied, returning the area to its initial state without problems or adverse effects.</p>', '<p><strong>INDICATIONS: </strong></p>
<ul><li>Volume loss under the eyes (sunken under-eyes)</li><li>Patients who feel their under-eye area makes them look tired</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergy to the product</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately</li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours</li></ul>
<p><strong>SIDE EFFECTS: </strong></p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li></ul>', NULL, NULL),
(7, 1, 'bichectomia-no-invasiva', 'Bichectomía No Invasiva', NULL, 'La bichectomía química, es un procedimiento por el cual, a través de enzimas quemadoras de grasa localizada, se obtiene la destrucción del tejido adiposo localizado en pequeñas zonas del rostro (Mejillas). La terapia…', '2025/01/BICHECTOMIA-NO-INVASIVA-RIONEGRO-1024x683.jpg', '<p>La bichectomía química, es un procedimiento por el cual, a través de enzimas quemadoras de grasa localizada, se obtiene la destrucción del tejido adiposo localizado en pequeñas zonas del rostro (Mejillas).</p>
<p>La terapia enzimática es un método moderno que inyecta enzimas locales como lipasa, colagenasa, hialuronidasa y liasa en la piel y el tejido subcutáneo para reducir la grasa localizada, en este caso la grasa ubicada en las mejillas.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que buscan que las mejillas se vean más estilizadas y mejorar la apariencia de tu rostro</li><li>Armonización fácil </li><li>Pacientes con exceso de grasa en las mejillas </li><li>Rejuvenece la expresión facial y tensa la piel.</li><li>Pacientes que prefieren los procedimientos no invasivos que ofrece resultados en poco tiempo, no requiere largos periodos de recuperación y con resultados que persisten en el tiempo</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10 </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>No realizarlo en estado de embarazo o lactancia.</li><li>No realizarlo si hay historial de alergias al ácido hialurónico o alguna de las enzimas.</li><li>No realizar si se encuentra en tratamiento oncológico (activo en los últimos 6 meses).</li><li>No realizarlo si se encuentra en tratamiento con antibióticos, antihistamínicos, corticoesteroides, betabloqueadores, retinoides, ácido azelaico, terapias anti acné o cuyo tratamiento haya finalizado en 2 semanas anteriores.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener una dieta balanceada.</li><li>Beber abundante agua.</li><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li><li>No realizar otros tratamientos en la zona posterior al tratamiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Malestar general, que se reducen con el uso de analgésicos antiinflamatorios no esteroides (AINEs).</li></ul>', 1, 0, 1, 0, 1, 70, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Non-Surgical Buccal Fat Reduction', NULL, 'Chemical buccal fat reduction is a procedure in which localized fat-burning enzymes are used to destroy the adipose tissue located in small areas of the face (cheeks). Enzyme…', '<p>Chemical buccal fat reduction is a procedure in which localized fat-burning enzymes are used to destroy the adipose tissue located in small areas of the face (cheeks).</p>
<p>Enzyme therapy is a modern method that injects local enzymes such as lipase, collagenase, hyaluronidase, and lyase into the skin and subcutaneous tissue to reduce localized fat, in this case the fat located in the cheeks.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want their cheeks to look slimmer and to improve the appearance of their face</li><li>Facial harmonization</li><li>Patients with excess fat in the cheeks</li><li>Rejuvenates facial expression and tightens the skin.</li><li>Patients who prefer non-invasive procedures that deliver results in a short time, do not require long recovery periods, and offer long-lasting results</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Do not undergo this treatment while pregnant or breastfeeding.</li><li>Do not undergo it if you have a history of allergy to hyaluronic acid or any of the enzymes.</li><li>Do not undergo it if you are receiving cancer treatment (active within the last 6 months).</li><li>Do not undergo it if you are being treated with antibiotics, antihistamines, corticosteroids, beta-blockers, retinoids, azelaic acid, or acne therapies, or if such treatment ended within the previous 2 weeks.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Maintain a balanced diet.</li><li>Drink plenty of water.</li><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li><li>Do not undergo other treatments in the area after this treatment.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>General discomfort, which can be relieved with nonsteroidal anti-inflammatory drugs (NSAIDs).</li></ul>', NULL, NULL),
(8, 1, 'rinomodelacion', 'Rinomodelación', NULL, 'Es un procedimiento estético no quirúrgico que se utiliza para corregir y mejorar la forma de la nariz mediante la inyección de rellenos dérmicos, generalmente a base de ácido hialurónico. La rinomodelación también…', '2025/01/RINOMODELACION-RIONEGRO-683x1024.jpg', '<p>Es un procedimiento estético no quirúrgico que se utiliza para corregir y mejorar la forma de la nariz mediante la inyección de rellenos dérmicos, generalmente a base de ácido hialurónico.</p>
<p>La rinomodelación también se puede realizar con hilos tensores siendo esta una técnica no quirúrgica que utiliza hilos para mejorar la forma y estructura de la nariz. En la consulta médica se determina si el paciente requiere la técnica combinada.</p>', '<p><strong>INDICACIONES :</strong></p>
<ul><li>Corrección de pequeñas irregularidades o asimetrías en la nariz </li><li>Mejorar la forma del tabique nasal </li><li>Levantar la punta de la nariz</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<p>No consumir alcohol dos días antes del procedimiento<br>Evitar el consumo de medicamentos como Aspirinas<br>Asistir sin maquillaje <br>Informar sobre alergias </p>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>3/10 – Anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes alérgicos al ácido hialurónico</li><li>infecciones activas en la zona del tratamiento</li><li>Trastornos de la coagulación</li><li>Embarazo o lactancia </li><li>Enfermedades autoinmunes sin control adecuado</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar la exposición al sol</li><li>No aplicar presión o masaje en la zona durante las primeras 24 horas</li><li>Evitar ejercicio intenso y actividades que aumenten el flujo sanguíneo al menos por 72 horas.</li><li>Seguir indicaciones del médico tratante </li></ul>
<p><strong>EFECTOS SECUNDARIOS</strong></p>
<ul><li>Inflamación y enrojecimiento </li><li>Equimosis </li><li>Zonas blanquecinas</li><li>Dolor </li><li>Asimetría o irregularidades en la zona</li><li>Rechazo al hilo</li></ul>', 1, 0, 1, 0, 1, 80, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Non-Surgical Rhinoplasty (Nose Reshaping)', NULL, 'A non-surgical aesthetic procedure used to correct and improve the shape of the nose by injecting dermal fillers, usually hyaluronic acid-based. Non-surgical rhinoplasty can also…', '<p>A non-surgical aesthetic procedure used to correct and improve the shape of the nose by injecting dermal fillers, usually hyaluronic acid-based.</p>
<p>Non-surgical rhinoplasty can also be performed with lifting threads, a non-surgical technique that uses threads to improve the shape and structure of the nose. During the medical consultation, the doctor determines whether the patient requires the combined technique.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Correction of small irregularities or asymmetries of the nose</li><li>Improve the shape of the nasal bridge</li><li>Lift the tip of the nose</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<p>Do not drink alcohol for two days before the procedure<br>Avoid taking medications such as aspirin<br>Come without makeup<br>Let us know about any allergies</p>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>3/10 – with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients allergic to hyaluronic acid</li><li>Active infections in the treatment area</li><li>Clotting disorders</li><li>Pregnancy or breastfeeding</li><li>Autoimmune diseases that are not adequately controlled</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid sun exposure</li><li>Do not apply pressure to or massage the area during the first 24 hours</li><li>Avoid strenuous exercise and activities that increase blood flow for at least 72 hours.</li><li>Follow your treating physician''s instructions</li></ul>
<p><strong>SIDE EFFECTS</strong></p>
<ul><li>Swelling and redness</li><li>Bruising</li><li>Whitish areas</li><li>Pain</li><li>Asymmetry or irregularities in the area</li><li>Thread rejection</li></ul>', NULL, NULL),
(9, 1, 'tratamiento-para-labios-y-contorno-labial', 'Tratamiento para Labios y Contorno Labial', 'Tratamiento para Labios', 'Procedimiento estético que mejora la forma, volumen y definición de los labios, así como la suavidad del contorno labial. Se utilizan técnicas como la aplicación de ácido hialurónico para hidratar, perfilar y…', '2025/01/TRATAMIENTOS-PARA-LABIOS-CONTORNO-LABIAL-RIONEGRO-683x1024.jpg', '<p>Procedimiento estético que mejora la forma, volumen y definición de los labios, así como la suavidad del contorno labial. Se utilizan técnicas como la aplicación de ácido hialurónico para hidratar, perfilar y corregir líneas finas, logrando una apariencia más juvenil, simétrica y armoniosa.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Este tratamiento está indicado para pacientes que deseen un aumento de volumen en los labios, definición del contorno y corregir asimetrías.</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>Evitar medicamentos como Aspirinas</li><li>Evitar consumir alcohol dos días antes </li><li>Asistir a la cita con la zona limpia</li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>4/10- Anestesia</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Infecciones activas </li></ul>
<ul><li>Embarazo y lactancia</li></ul>
<ul><li>problemas de coagulación</li></ul>
<ul><li>Enfermedades autoinmunes</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar el consumo de alcohol y tabaco </li><li>Realizar masaje en caso que el personal médico lo recomiende </li><li>Evitar ejercicio las primeras 72 horas </li><li>Hidratar la zona </li><li>Evitar dar besos succionados las primeras 72 horas. </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación</li><li>Morados </li><li>Dolor y sensibilidad </li><li>Enrojecimiento</li><li>Abultamientos</li></ul>', 1, 0, 1, 0, 1, 90, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Lip and Lip Contour Treatment', 'Lip Treatment', 'An aesthetic procedure that improves the shape, volume, and definition of the lips, as well as the smoothness of the lip contour. Techniques such as hyaluronic acid are used to hydrate, define, and…', '<p>An aesthetic procedure that improves the shape, volume, and definition of the lips, as well as the smoothness of the lip contour. Techniques such as hyaluronic acid are used to hydrate, define, and correct fine lines, achieving a more youthful, symmetrical, and harmonious appearance.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>This treatment is indicated for patients who want to increase lip volume, define the lip contour, and correct asymmetries.</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Avoid medications such as aspirin</li><li>Avoid drinking alcohol for two days beforehand</li><li>Come to your appointment with the area clean</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>4/10 – with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active infections</li></ul>
<ul><li>Pregnancy and breastfeeding</li></ul>
<ul><li>Clotting problems</li></ul>
<ul><li>Autoimmune diseases</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid alcohol and tobacco</li><li>Massage the area if recommended by the medical staff</li><li>Avoid exercise for the first 72 hours</li><li>Keep the area moisturized</li><li>Avoid suction kissing for the first 72 hours.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Bruising</li><li>Pain and tenderness</li><li>Redness</li><li>Lumps</li></ul>', NULL, NULL),
(10, 1, 'relleno-surco-nasogeniano', 'Relleno Surco Nasogeniano', NULL, 'El surco nasogeniano es la línea de expresión que se forma con la edad en los laterales de los labios, desde el final de la nariz hasta debajo de la boca. Estas arrugas son las primeras que suelen aparecer debido a…', '2025/10/RELLENO-SURCO-NASOGENIANO-683x1024.jpg', '<p>El surco nasogeniano es la línea de expresión que se forma con la edad en los laterales de los labios, desde el final de la nariz hasta debajo de la boca. Estas arrugas son las primeras que suelen aparecer debido a una continua gesticulación. Por ello, el relleno del surco nasogeniano con ácido hialurónico se recomienda a pacientes a partir de los 35 años. </p>
<p>El relleno del surco nasogeniano con ácido hialurónico permite rejuvenecer el rostro y reducir dichas marcas de expresión aportando a la piel una mayor hidratación y firmeza para que luzca más joven. El relleno con ácido hialurónico de estos surcos es un tratamiento antiarrugas sencillo y con unos resultados naturales que no alteran la expresión ni forma del rostro de los pacientes.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Mejorar la apariencia del surco nasogeniano </li></ul>
<ul><li>Envejecimiento desde grado I hasta grado II</li></ul>
<ul><li>Armonización facial </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>25 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar accesorios que hagan presión en los sitios de punción como: cascos, gorros, sombreros, o balacas</li><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Puede producirse alguna asimetría en la cara ya que la base del propio rostro es asimétrico.</li><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Puede notar la presencia de algún «bultito» durante aproximadamente una semana.</li></ul>', 1, 0, 1, 0, 1, 100, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Nasolabial Fold Filler', NULL, 'The nasolabial fold is the expression line that forms with age on either side of the lips, from the base of the nose to below the mouth. These wrinkles are usually the first to appear due to…', '<p>The nasolabial fold is the expression line that forms with age on either side of the lips, from the base of the nose to below the mouth. These wrinkles are usually the first to appear due to constant facial movement. For this reason, nasolabial fold filler with hyaluronic acid is recommended for patients aged 35 and older.</p>
<p>Nasolabial fold filler with hyaluronic acid rejuvenates the face and reduces these expression lines, giving the skin greater hydration and firmness for a more youthful look. Filling these folds with hyaluronic acid is a simple anti-wrinkle treatment with natural results that do not alter the patient''s facial expression or face shape.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Improve the appearance of the nasolabial fold</li></ul>
<ul><li>Grade I to grade II aging</li></ul>
<ul><li>Facial harmonization</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>25 minutes</p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergies</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not wear accessories that put pressure on the injection sites, such as helmets, caps, hats, or headbands</li><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately</li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “lump” for approximately one week.</li></ul>', NULL, NULL),
(11, 1, 'tratamientos-de-menton', 'Tratamientos de Mentón', NULL, 'Procedimientos estéticos diseñados para mejorar la proyección, simetría y definición del mentón. Se pueden realizar con ácido hialurónico para aumentar volumen y corregir asimetrías, o con hilos tensores para…', '2025/01/TRATAMIENTOS-MENTON-RIONEGRO-1024x702.jpg', '<p>Procedimientos estéticos diseñados para mejorar la proyección, simetría y definición del mentón. Se pueden realizar con ácido hialurónico para aumentar volumen y corregir asimetrías, o con hilos tensores para reafirmar la zona. Estos tratamientos ayudan a equilibrar el perfil facial y aportar mayor armonía al rostro</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Esta indicado para pacientes que desean mejorar el contorno del mentón brindándole proyección y corrigiendo asimetrías.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No consumir alcohol dos días antes de realizar el procedimiento</li></ul>
<ul><li>Asistir a la cita con la piel sin maquillaje </li></ul>
<ul><li>Evitar el consumo de medicamentos como Aspirinas </li></ul>
<p><strong>DURACIÓN:</strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10 – Anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia </li><li>Enfermedades de la piel </li><li>Trastornos de coagulación </li><li>Enfermedades autoinmunes</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar tocarse el área</li><li>Evitar actividades intensas </li><li>No exponerse a fuentes de calor (turcos, saunas, jacuzzi) </li><li>Evitar aplicar maquillaje en el área tratada en las próximas 24 horas </li><li>Seguir instrucciones médicas</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación </li><li>Morados </li><li>Enrojecimiento</li><li>Dolor </li><li>Sensibilidad </li></ul>', 1, 0, 1, 0, 1, 110, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Chin Treatments', NULL, 'Aesthetic procedures designed to improve the projection, symmetry, and definition of the chin. They can be performed with hyaluronic acid to add volume and correct asymmetries, or with lifting threads to…', '<p>Aesthetic procedures designed to improve the projection, symmetry, and definition of the chin. They can be performed with hyaluronic acid to add volume and correct asymmetries, or with lifting threads to firm the area. These treatments help balance the facial profile and bring greater harmony to the face</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Indicated for patients who want to improve the contour of the chin by adding projection and correcting asymmetries.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not drink alcohol for two days before the procedure</li></ul>
<ul><li>Come to your appointment with your skin free of makeup</li></ul>
<ul><li>Avoid taking medications such as aspirin</li></ul>
<p><strong>DURATION:</strong> 30 minutes</p>
<p><strong>PAIN: </strong>4/10 – with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding</li><li>Skin diseases</li><li>Clotting disorders</li><li>Autoimmune diseases</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid touching the area</li><li>Avoid strenuous activities</li><li>Avoid exposure to heat sources (steam rooms, saunas, hot tubs)</li><li>Avoid applying makeup to the treated area for the next 24 hours</li><li>Follow medical instructions</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Bruising</li><li>Redness</li><li>Pain</li><li>Tenderness</li></ul>', NULL, NULL),
(12, 1, 'marcacion-mandibular', 'Marcación Mandibular', NULL, 'La marcación mandibular completa consiste en inyectar con finas agujas ácido hialurónico de alta densidad para conseguir un rostro más definido y una apariencia más armoniosa y juvenil . La cantidad de ácido…', '2025/01/MARCACION-MANDIBULAR-RIONEGRO-683x1024.jpg', '<p>La marcación mandibular completa consiste en inyectar con finas agujas ácido hialurónico de alta densidad para conseguir un rostro más definido y una apariencia más armoniosa y juvenil . La cantidad de ácido hialurónico que se inyecta dependerá de las necesidades del paciente.</p>', '<p><strong>INDICACIONES: </strong></p>
<ul><li>Pacientes (hombres y mujeres) que desean mejorar la forma del mentón y la mandíbula</li><li>Pacientes que quieren proporcionar un aspecto más joven y fresco, acentuar rasgos faciales </li><li>Realización de ovalo facial</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar accesorios que hagan presión en los sitios de punción como: cascos, gorros, sombreros, o balacas</li><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Puede producirse alguna asimetría en la cara ya que la base del propio rostro es asimétrico.</li><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Puede notar la presencia de algún «bultito» durante aproximadamente una semana</li></ul>', 1, 0, 1, 0, 1, 120, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Jawline Contouring', NULL, 'Full jawline contouring consists of injecting high-density hyaluronic acid with fine needles to achieve a more defined face and a more harmonious, youthful appearance. The amount of hyaluronic…', '<p>Full jawline contouring consists of injecting high-density hyaluronic acid with fine needles to achieve a more defined face and a more harmonious, youthful appearance. The amount of hyaluronic acid injected will depend on the patient''s needs.</p>', '<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients (men and women) who want to improve the shape of the chin and jaw</li><li>Patients who want a younger, fresher look and to accentuate their facial features</li><li>Defining the facial oval</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>4/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergies</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not wear accessories that put pressure on the injection sites, such as helmets, caps, hats, or headbands</li><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately</li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “lump” for approximately one week.</li></ul>', NULL, NULL),
(13, 1, 'tratamiento-de-jawls-lineas-mandibulares', 'Tratamiento de Jawls (Líneas Mandibulares)', 'Tratamiento de Líneas Mandibulares', 'Se trabaja con ácido hialurónico se utiliza para definir y mejorar la línea de la mandíbula y el contorno facial. Este procedimiento puede ayudar a crear una apariencia más firme y juvenil en la zona del mentón y la…', '2025/01/TRATAMIENTO-DE-JAWLS-LINEAS-MANDIBULARES-RIONEGRO-1024x683.jpg', '<p>Se trabaja con ácido hialurónico se utiliza para definir y mejorar la línea de la mandíbula y el contorno facial. Este procedimiento puede ayudar a crear una apariencia más firme y juvenil en la zona del mentón y la mandíbula.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>pacientes que desean definir el contorno mandibular</li><li>pacientes que presentan perdida del volumen facial</li><li>corrección de asimetrías, mejorar el perfil facial y mandíbulas poco definidas.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Evitar el consumo de alcohol dos días antes de realizar el procedimiento</li><li>Asistir con la zona a tratar sin maquillaje </li><li>Evitar el consumo de medicamentos como Aspirinas</li><li>Evitar golpes en la zona</li></ul>
<p><strong>DURACIÓN: </strong>40 minutos </p>
<p><strong>DOLOR: </strong>4/10- Anestesia</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia</li><li>Enfermedades de la piel activas </li><li>Alergias </li><li>Trastornos de coagulación</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Evitar tocar la zona </li><li>Evitar realizar ejercicio las primeras 24 horas </li><li>No exponerse a fuentes de calor (turco, saunas, jacuzzi) </li></ul>
<p><strong>EFECTOS SECUNDARIOS</strong></p>
<ul><li>Inflamación </li><li>Enrojecimiento </li><li>Sensibilidad</li><li>Morados</li><li>Dolor</li></ul>', 1, 0, 1, 0, 1, 130, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Jowl Treatment (Jawlines)', 'Jawline Treatment', 'Hyaluronic acid is used to define and improve the jawline and facial contour. This procedure can help create a firmer, more youthful appearance in the chin and…', '<p>Hyaluronic acid is used to define and improve the jawline and facial contour. This procedure can help create a firmer, more youthful appearance in the chin and jaw area.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to define the jaw contour</li><li>Patients with facial volume loss</li><li>Correction of asymmetries, improvement of the facial profile, and poorly defined jawlines.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Avoid drinking alcohol for two days before the procedure</li><li>Come with the treatment area free of makeup</li><li>Avoid taking medications such as aspirin</li><li>Avoid bumps or blows to the area</li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>4/10 – with anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding</li><li>Active skin diseases</li><li>Allergies</li><li>Clotting disorders</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid touching the area</li><li>Avoid exercise for the first 24 hours</li><li>Avoid exposure to heat sources (steam rooms, saunas, hot tubs)</li></ul>
<p><strong>SIDE EFFECTS</strong></p>
<ul><li>Swelling</li><li>Redness</li><li>Tenderness</li><li>Bruising</li><li>Pain</li></ul>', NULL, NULL),
(14, 1, 'tratamiento-de-bruxismo', 'Tratamiento de Bruxismo', NULL, 'El bruxismo es un hábito involuntario que provoca que las personas aprieten y contraigan la mandíbula fuertemente, haciendo rechinar los dientes sin ningún objetivo funcional. El tratamiento para el bruxismo con…', '2025/01/TRATAMIENTO-PARA-BRUXISMO-RIONEGRO-1024x683.jpg', '<p>El bruxismo es un hábito involuntario que provoca que las personas aprieten y contraigan la mandíbula fuertemente, haciendo rechinar los dientes sin ningún objetivo funcional.</p>
<p>El tratamiento para el bruxismo con bótox consiste en la infiltración de toxina botulínica en los músculos maseteros con el objetivo de relajarlos y poder eliminar la fuerza excesiva que realizan a diario.</p>
<p>Es un tratamiento ambulatorio y poco invasivo. El paciente será sometido a una evaluación estética integral, donde la doctora Natalia Elejalde evaluarán su caso y estimarán cuántas unidades de bótox se utilizarán según sus necesidades.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Disminuir la tensión y relajar los músculos maseteros cuando existe bruxismo.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10 </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li></ul>', 1, 0, 1, 0, 1, 140, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Bruxism Treatment', NULL, 'Bruxism is an involuntary habit that causes people to clench and tighten their jaw forcefully, grinding their teeth with no functional purpose. Bruxism treatment with…', '<p>Bruxism is an involuntary habit that causes people to clench and tighten their jaw forcefully, grinding their teeth with no functional purpose.</p>
<p>Bruxism treatment with Botox consists of injecting botulinum toxin into the masseter muscles in order to relax them and eliminate the excessive force they exert every day.</p>
<p>It is an outpatient, minimally invasive treatment. The patient will undergo a comprehensive aesthetic evaluation, in which Dr. Natalia Elejalde will assess the case and estimate how many units of Botox will be needed according to the patient''s needs.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>To reduce tension and relax the masseter muscles when bruxism is present.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>No sports for 24 hours after the application</li></ul>
<ul><li>Avoid the sun</li></ul>
<ul><li>Do not touch or massage the area</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>', NULL, NULL),
(15, 1, 'bioestimuladores-de-colageno', 'Bioestimuladores de Colágeno', NULL, 'Son sustancias que promueven la producción de colágeno en la piel. Se utilizan comúnmente en tratamientos estéticos para mejorar la elasticidad y firmeza de la piel, así como para reducir arrugas y líneas finas.…', '2025/01/BIOESTIMULACION-DE-COLAGENO-RIONEGRO-1-1024x683.jpg', '<p>Son sustancias que promueven la producción de colágeno en la piel. Se utilizan comúnmente en tratamientos estéticos para mejorar la elasticidad y firmeza de la piel, así como para reducir arrugas y líneas finas. Estos tratamientos pueden variar en su duración y resultados.</p>', '<p><strong>Radiesse: </strong>Conocido como hidroxiapatita de calcio, es una sustancia que se encuentra de forma natural en nuestro cuerpo especialmente en los huesos y dientes, nos ayuda a mejorar la apariencia de la piel y restaurar el volumen facial.</p>
<p><strong>Sculptra: </strong>Es utilizado para mejorar la textura y firmeza de la piel , su principal componente es el ácido poliláctico, una sustancia biodegradable que estimula la producción de colágeno en la piel.</p>
<p><strong><br></strong><strong>Harmonyca:</strong> Combina dos ingredientes hidroxiapatita de calcio y ácido hialurónico. Esta combinación permite mejorar la apariencia de la piel, restaurar el volumen facial y estimular la producción de colágeno de forma natural.<strong></p>
<p></strong></p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes que presentan flacidez</li><li>arrugas y líneas finas</li><li>textura irregular de la piel</li><li>perdida de volumen</li><li>prevención del envejecimiento.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No consumir bebidas alcohólicas dos días antes de realizar el procedimiento</li><li>Asistir con la piel limpia al procedimiento </li><li>No tomar medicamentos como la Aspirina</li><li>No tener alergias activas </li></ul>
<p><strong>DURACIÓN: </strong>40 minutos</p>
<p><strong>DOLOR: </strong>4/10 – Anestesia</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y lactancia</li><li>Enfermedades autoinmunes</li><li>Trastornos de coagulación</li><li>Infecciones activas </li><li>Alergias o hipersensibilidad</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponerse a fuentes de calor (turco, jacuzzi, sauna)</li><li>Evitar la exposición al sol</li><li>No tocar la zona </li><li>Mantener la piel hidratada </li><li>No realizar ejercicio las primeras 24 horas</li><li>Seguir las indicaciones del médico tratante </p>
<p></li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación</li><li>Enrojecimiento </li><li>Dolor </li><li>Morados</li><li>Sensación de dureza </li><li>Reacciones alérgicas</li></ul>', 1, 0, 1, 0, 1, 150, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Collagen Biostimulators', NULL, 'These are substances that promote collagen production in the skin. They are commonly used in aesthetic treatments to improve skin elasticity and firmness, as well as to reduce wrinkles and fine lines…', '<p>These are substances that promote collagen production in the skin. They are commonly used in aesthetic treatments to improve skin elasticity and firmness, as well as to reduce wrinkles and fine lines. These treatments may vary in duration and results.</p>', '<p><strong>Radiesse: </strong>Known as calcium hydroxylapatite, it is a substance found naturally in our body, especially in bones and teeth. It helps improve the appearance of the skin and restore facial volume.</p>
<p><strong>Sculptra: </strong>It is used to improve skin texture and firmness. Its main component is poly-L-lactic acid, a biodegradable substance that stimulates collagen production in the skin.</p>
<p><strong><br></strong><strong>Harmonyca:</strong> It combines two ingredients: calcium hydroxylapatite and hyaluronic acid. This combination helps improve the appearance of the skin, restore facial volume, and naturally stimulate collagen production.<strong></p>
<p></strong></p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with skin laxity</li><li>Wrinkles and fine lines</li><li>Uneven skin texture</li><li>Volume loss</li><li>Aging prevention.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not drink alcohol for two days before the procedure</li><li>Arrive for the procedure with clean skin </li><li>Do not take medications such as aspirin</li><li>Do not have any active allergies </li></ul>
<p><strong>DURATION: </strong>40 minutes</p>
<p><strong>PAIN: </strong>4/10 – Anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding</li><li>Autoimmune diseases</li><li>Blood clotting disorders</li><li>Active infections </li><li>Allergies or hypersensitivity</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid heat sources (steam room, hot tub, sauna)</li><li>Avoid sun exposure</li><li>Do not touch the area </li><li>Keep the skin moisturized </li><li>Do not exercise for the first 24 hours</li><li>Follow your treating physician''s instructions </p>
<p></li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Redness </li><li>Pain </li><li>Bruising</li><li>A sensation of hardness </li><li>Allergic reactions</li></ul>', NULL, NULL),
(16, 1, 'mesoterapia-facial', 'Mesoterapia Facial', NULL, 'La mesoterapia fácil es un tratamiento estético no quirúrgico que consiste en la aplicación de pequeñas inyecciones de sustancias nutritivas, vitaminas, minerales y otros ingredientes activos de la capa media de la…', '2025/01/MESOTERAPIA-FACIAL-RIONEGRO-683x1024.jpg', '<p>La mesoterapia fácil es un tratamiento estético no quirúrgico que consiste en la aplicación de pequeñas inyecciones de sustancias nutritivas, vitaminas, minerales y otros ingredientes activos de la capa media de la piel del rostro, aclarando y rejuveneciendo la piel, mejorado la estimulación de colágeno y dando una apariencia de una piel hidratada y no invasiva </p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean hidratar y nutrir la piel </li></ul>
<ul><li>Pacientes que desean rejuvenecer la piel </li></ul>
<ul><li>Pacientes que desean aclarar la piel </li></ul>
<ul><li>Pacientes que desean realizar una estimulación de colágeno </li></ul>
<p><strong>CUIDADOS PREVIOS </strong></p>
<ul><li>No tener aplicado ningún tipo de crema ni maquillaje el día del procedimiento </li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo o lactancia </li></ul>
<ul><li>Infecciones activas en la piel </li></ul>
<ul><li>Alergia a algún componente de la mesoterapia </li></ul>
<ul><li>Trastornos de coagulación </li></ul>
<ul><li>Historial de cicatrización anormal </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>evitar la exposición al sol </li></ul>
<ul><li>no aplicar maquillaje durante 2 días después del tratamiento </li></ul>
<ul><li>seguir indicaciones medica </li></ul>
<p><strong>EFECTOS SECUNDARIOS </strong></p>
<ul><li>enrojecimiento </li></ul>
<ul><li>inflamación</li></ul>
<ul><li>sensibilidad o dolor </li></ul>
<ul><li>picazón</li></ul>', 1, 1, 1, 0, 1, 160, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Mesotherapy', NULL, 'Facial mesotherapy is a non-surgical aesthetic treatment that involves small injections of nourishing substances, vitamins, minerals, and other active ingredients into the middle layer of the…', '<p>Facial mesotherapy is a non-surgical aesthetic treatment that involves small injections of nourishing substances, vitamins, minerals, and other active ingredients into the middle layer of the facial skin. It brightens and rejuvenates the skin, enhances collagen stimulation, and gives the skin a hydrated appearance in a non-invasive way. </p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to hydrate and nourish their skin </li></ul>
<ul><li>Patients who want to rejuvenate their skin </li></ul>
<ul><li>Patients who want to brighten their skin </li></ul>
<ul><li>Patients who want to stimulate collagen production </li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not wear any cream or makeup on the day of the procedure </li></ul>
<p><strong>DURATION: </strong>20 minutes </p>
<p><strong>PAIN: </strong>3/10 – topical anesthesia </p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy or breastfeeding </li></ul>
<ul><li>Active skin infections </li></ul>
<ul><li>Allergy to any component of the mesotherapy solution </li></ul>
<ul><li>Blood clotting disorders </li></ul>
<ul><li>History of abnormal scarring </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid sun exposure </li></ul>
<ul><li>Do not wear makeup for 2 days after the treatment </li></ul>
<ul><li>Follow your doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS: </strong></p>
<ul><li>Redness </li></ul>
<ul><li>Swelling</li></ul>
<ul><li>Tenderness or pain </li></ul>
<ul><li>Itching</li></ul>', NULL, NULL),
(17, 1, 'tratamiento-de-aranitas-faciales', 'Tratamiento de Arañitas Faciales', NULL, 'Procedimiento estético no invasivo que elimina pequeñas venas visibles en el rostro, conocidas como arañitas. Se utilizan tecnologías como láser vascular o luz pulsada intensa (IPL), que actúan directamente sobre los…', '2025/01/TRATAMIENTO-PARA-ARANITAS-FACIALES-RIONEGRO-683x1024.jpg', '<p>Procedimiento estético no invasivo que elimina pequeñas venas visibles en el rostro, conocidas como arañitas. Se utilizan tecnologías como láser vascular o luz pulsada intensa (IPL), que actúan directamente sobre los vasos dilatados sin dañar la piel circundante. El tratamiento mejora la apariencia de la piel, reduce el enrojecimiento y aporta un aspecto más uniforme y rejuvenecido.</p>
<p>El tratamiento para arañitas faciales, también conocidas como telangiectasias o capilares dilatados, pueden variar según la severidad y la causa, así como sus tratramiento</p>', '<p><strong>CON SPIDER </strong></p>
<p>Se utilizan microagujas descartables, esterilizadas y recubiertas con un material aislante que protege los tejidos circundantes. La sesión dura alrededor de 20 minutos. En ese lugar queda una pequeña cascarita que desaparece en 10 días.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Telangiectasias</li><li>Cuperosis</li><li>rosácea </li><li>puntos rubí.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>aplicar cicatrizante en la zona trata </li></ul>
<ul><li>no retirar la costra bruscamente dejar que caiga sola</li></ul>
<ul><li>aplicar protector solar </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li></ul>
<ul><li>no uso de maquillaje por 10 días</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Leve eritema (rojez)</li><li>Leve edema (Inflamación)</li><li>Ardor o picor en la zona </li><li>Aparición de costras </li><li>Hiperpigmentación por mal cuidado posterior</li></ul>
<p><strong>CON LÁSER </strong></p>
<p>Las telangiectasias faciales son lesiones de la piel del rostro que necesariamente, requieren tratamientos sucesivos, simultáneos y seguros como la fotocoagulación a través del láser o las luces pulsadas, que deben ser aplicados por un dermatólogo experimentado.</p>
<p>El láser de KTP de 532 nm es altamente efectivo para las lesiones vasculares superficiales de escaso diámetro, como las arañas vasculares del rostro. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Telangiectasias</li><li>rosácea </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos zona </p>
<p><strong>DOLOR: </strong>5/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>aplicar cicatrizante en la zona trata </li></ul>
<ul><li>no retirar la costra bruscamente dejar que caiga sola</li></ul>
<ul><li>aplicar protector solar </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li></ul>
<ul><li>no uso de maquillaje por 10 días</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Leve eritema (rojez)</li><li>Leve edema (Inflamación)</li><li>Ardor o picor en la zona </li><li>Aparición de costras </li><li>Hiperpigmentación por mal cuidado posterior</li></ul>', 1, 0, 1, 0, 1, 170, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Spider Vein Treatment', NULL, 'A non-invasive aesthetic procedure that removes small visible veins on the face, known as spider veins. Technologies such as vascular laser or intense pulsed light (IPL) are used, acting directly on the…', '<p>A non-invasive aesthetic procedure that removes small visible veins on the face, known as spider veins. Technologies such as vascular laser or intense pulsed light (IPL) are used, acting directly on the dilated vessels without damaging the surrounding skin. The treatment improves the appearance of the skin, reduces redness, and provides a more even, rejuvenated look.</p>
<p>Treatment for facial spider veins, also known as telangiectasias or dilated capillaries, may vary depending on their severity and cause.</p>', '<p><strong>WITH SPIDER </strong></p>
<p>Disposable, sterilized microneedles coated with an insulating material that protects the surrounding tissue are used. The session lasts about 20 minutes. A small scab remains at the treated spot and disappears within 10 days.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Telangiectasias</li><li>Couperose</li><li>Rosacea </li><li>Cherry angiomas (ruby spots).</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>5/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Apply a healing ointment to the treated area </li></ul>
<ul><li>Do not pull off the scab; let it fall off on its own</li></ul>
<ul><li>Apply sunscreen </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area, to avoid pigmentation or scarring </li></ul>
<ul><li>No makeup for 10 days</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li><li>Scabbing </li><li>Hyperpigmentation due to improper aftercare</li></ul>
<p><strong>WITH LASER </strong></p>
<p>Facial telangiectasias are skin lesions of the face that necessarily require successive, simultaneous, and safe treatments, such as photocoagulation with laser or pulsed light, which must be performed by an experienced dermatologist.</p>
<p>The 532 nm KTP laser is highly effective for small-diameter superficial vascular lesions, such as facial spider veins. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Telangiectasias</li><li>Rosacea </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes per area </p>
<p><strong>PAIN: </strong>5/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Apply a healing ointment to the treated area </li></ul>
<ul><li>Do not pull off the scab; let it fall off on its own</li></ul>
<ul><li>Apply sunscreen </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area, to avoid pigmentation or scarring </li></ul>
<ul><li>No makeup for 10 days</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li><li>Scabbing </li><li>Hyperpigmentation due to improper aftercare</li></ul>', NULL, NULL),
(18, 1, 'lifting-facial-no-invasivo', 'Lifting Facial No Invasivo', NULL, 'Este hace referencia a una variedad de tratamientos estéticos diseñados para mejorar la apariencia del rostro sin necesidad de cirugía. Estos tratamientos suelen enfocarse en tensar la piel, reducir arrugas y…', '2025/01/LIFTING-FACIAL-NO-INVASIVO-RIONEGRO-683x1024.jpg', '<p>Este hace referencia a una variedad de tratamientos estéticos diseñados para mejorar la apariencia del rostro sin necesidad de cirugía. Estos tratamientos suelen enfocarse en tensar la piel, reducir arrugas y restaurar el volumen de la piel, estos tratamientos pueden requerir un poco de tiempo y ofrecen resultados naturales.</p>', '<p><strong>CON ENDYMED</strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada ayudando a lograr la retracción y el tensado de la piel, mejorar su calidad y grosor y disminuir la flacidez”.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Para pacientes tengan flacidez facial</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona ni depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento</li><li>Pequeñas costras </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>hiperpigmentación post inflamatoria </li></ul>
<p><strong>CON CONTOUR SHAPE</strong></p>
<p>El Contour Shape es un equipo muy completo que usa 4 tecnologías diferentes, Radiofrecuencia Bipolar, Infrarrojo, Endermología y vacumterapia, éstas diferentes tecnologías trabajan en conjunto para lograr la reducción del espesor de la célula grasa consiguiendo una notable mejoría en la flacidez facial.</p>
<p>¡¡La formación de colágeno logra mejorar la flacidez facial!</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez facial</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos por zona </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez facial.</p>
<p>Activa el colágeno y elastina de la zona tratada para obtener piel firme y tensa.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez facial </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras</li></ul>', 1, 0, 1, 0, 1, 180, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Non-Invasive Facelift', NULL, 'This refers to a variety of aesthetic treatments designed to improve the appearance of the face without the need for surgery. These treatments usually focus on tightening the skin, reducing wrinkles, and…', '<p>This refers to a variety of aesthetic treatments designed to improve the appearance of the face without the need for surgery. These treatments usually focus on tightening the skin, reducing wrinkles, and restoring volume. They may take some time and deliver natural-looking results.</p>', '<p><strong>WITH ENDYMED</strong></p>
<p>EndyMed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deeper layers of the skin. The new skin generated through collagen production gradually replaces the affected skin, helping to retract and tighten the skin, improve its quality and thickness, and reduce skin laxity.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>For patients with facial skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Do not tan for at least 4 weeks before the treatment </li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>5/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If peeling occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>Use a healing ointment </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness</li><li>Small scabs </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Post-inflammatory hyperpigmentation </li></ul>
<p><strong>WITH CONTOUR SHAPE</strong></p>
<p>Contour Shape is a very comprehensive device that uses 4 different technologies: bipolar radiofrequency, infrared, endermology, and vacuum therapy. These technologies work together to reduce the thickness of fat cells, achieving a noticeable improvement in facial skin laxity.</p>
<p>Collagen formation helps improve facial skin laxity!</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with facial skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes per area </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise regularly </li></ul>
<ul><li>Maintain a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the impaired cellular mechanisms responsible for various aesthetic concerns, such as facial skin laxity.</p>
<p>It activates collagen and elastin in the treated area for firm, tight skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with facial skin laxity </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Arrive with clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the treatment area </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Maintain a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not manipulate the area or put it in contact with cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, warmth, persistent redness, scabs, or linear marks in the area, contact and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs</li></ul>', NULL, NULL),
(19, 1, 'tratamiento-de-enzimas-recombinandes', 'Tratamiento de Enzimas Recombinantes', NULL, 'Las enzimas recombinantes son una serie de enzimas (hialuronidasa, colagenasa y lipasa) que actúan en los tejidos para mejorar las zonas que requieran de reafirmación, eliminación de fibrosis e incluso eliminación de…', '2025/01/ENZIMAS-RECOMBINANTES-RIONEGRO-1024x683.jpg', '<p>Las enzimas recombinantes son una serie de enzimas (hialuronidasa, colagenasa y lipasa) que actúan en los tejidos para mejorar las zonas que requieran de reafirmación, eliminación de fibrosis e incluso eliminación de pequeñas cantidades de grasa.</p>
<p>Es un tratamiento no invasivo, que se realiza en la consulta y se colocan las enzimas a través de inyecciones con agujas muy delgadas.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Flacidez en rostro </li><li>Papada</li><li>Fibrosis</li><li>Cicatrices</li><li>Grasa localizada </li><li>Celulitis</li><li>Bolsas en la ojera</li><li>Estrías</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona a tratar el día de la sesión.</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>No realizarlo en estado de embarazo o lactancia.</li><li>No realizarlo si hay historial de alergias al ácido hialurónico o alguna de las enzimas.</li><li>No realizar si se encuentra en tratamiento oncológico (activo en los últimos 6 meses).</li><li>No realizarlo si se encuentra en tratamiento con antibióticos, antihistamínicos, corticoesteroides, betabloqueadores, retinoides, ácido azelaico, terapias anti acné o cuyo tratamiento haya finalizado en 2 semanas anteriores.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No realizar otros tratamientos en la zona posterior al tratamiento.</li><li> Mantener una dieta balanceada.</li><li>Beber abundante agua.</li><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Malestar general, que se reducen con el uso de analgésicos antiinflamatorios no esteroides (AINEs).</li></ul>', 1, 0, 1, 0, 1, 190, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Recombinant Enzyme Treatment', NULL, 'Recombinant enzymes are a group of enzymes (hyaluronidase, collagenase, and lipase) that act on tissues to improve areas that need firming, fibrosis removal, or even the removal of…', '<p>Recombinant enzymes are a group of enzymes (hyaluronidase, collagenase, and lipase) that act on tissues to improve areas that need firming, fibrosis removal, or even the removal of small amounts of fat.</p>
<p>It is a non-invasive, in-office treatment in which the enzymes are administered through injections with very fine needles.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Facial skin laxity </li><li>Double chin</li><li>Fibrosis</li><li>Scars</li><li>Localized fat </li><li>Cellulite</li><li>Under-eye bags</li><li>Stretch marks</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not apply any creams to the treatment area on the day of the session.</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Not to be performed during pregnancy or breastfeeding.</li><li>Not to be performed if there is a history of allergy to hyaluronic acid or any of the enzymes.</li><li>Not to be performed if you are undergoing cancer treatment (active within the last 6 months).</li><li>Not to be performed if you are being treated with antibiotics, antihistamines, corticosteroids, beta-blockers, retinoids, azelaic acid, or acne therapies, or if such treatment ended within the previous 2 weeks.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not undergo other treatments on the area after this treatment.</li><li> Maintain a balanced diet.</li><li>Drink plenty of water.</li><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>General discomfort, which can be relieved with nonsteroidal anti-inflammatory drugs (NSAIDs).</li></ul>', NULL, NULL),
(20, 1, 'acido-hialuronico-rionegro', 'Tratamientos con Ácido Hialurónico', NULL, 'El ácido hialurónico es un gran complemento para mejorar o fortalecer la estética, ya que este tratamiento puede aplicarse en zonas que se necesitan retocar debido a cambios producidos por la edad o factores externos…', '2025/01/TRATAMIENTOS-CON-ACIDO-HIALURONICO-RIONEGRO-683x1024.jpg', '<p>El ácido hialurónico es un gran complemento para mejorar o fortalecer la estética, ya que este tratamiento puede aplicarse en zonas que se necesitan retocar debido a cambios producidos por la edad o factores externos que afectaron significativamente la piel. En la medicina estética el ácido hialurónico inyectado es el tratamiento más utilizado para eliminar significativamente los signos naturales de la edad; las arrugas, líneas de expresión, reposición de volumen, aportando hidratación y revitalización.</p>', '<p><strong>INDICACIONES: </strong></p>
<ul><li>Arrugas.</li><li>Líneas de expresión.</li><li>Reposición de Pómulos</li><li>Relleno de Ojeras </li><li>Reposición de fosas temporales </li><li>Relleno de surco naso geniano</li><li>Relleno y perfilación de labios </li><li>Proyección de mentón </li><li>Perfilación mandibular </li><li>Rinomodelación </li><li>Armonización Facial </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona a tratar el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 a 40 minutos, dependiendo de la zona a tratar</p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar accesorios que hagan presión en los sitios de punción como: cascos, gorros, sombreros, o balacas</li><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Puede producirse alguna asimetría en la cara ya que la base del propio rostro es asimétrico.</li><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Puede notar la presencia de algún «bultito» durante aproximadamente una semana</li></ul>', 1, 0, 1, 0, 1, 200, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Hyaluronic Acid Treatments', NULL, 'Hyaluronic acid is a great complement for enhancing or strengthening your appearance, as this treatment can be applied to areas that need a touch-up due to changes caused by aging or external factors…', '<p>Hyaluronic acid is a great complement for enhancing or strengthening your appearance, as this treatment can be applied to areas that need a touch-up due to changes caused by aging or external factors that have significantly affected the skin. In aesthetic medicine, injectable hyaluronic acid is the most widely used treatment to significantly reduce the natural signs of aging, such as wrinkles and expression lines, and to restore volume, while providing hydration and revitalization.</p>', '<p><strong>INDICATIONS: </strong></p>
<ul><li>Wrinkles.</li><li>Expression lines.</li><li>Cheek volume restoration</li><li>Under-eye hollow (tear trough) filling </li><li>Temple volume restoration </li><li>Nasolabial fold filling</li><li>Lip filling and contouring </li><li>Chin projection </li><li>Jawline contouring </li><li>Non-surgical rhinoplasty (nose reshaping) </li><li>Facial harmonization </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the treatment area on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 to 40 minutes, depending on the treatment area</p>
<p><strong>PAIN: </strong>3/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergies </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not wear accessories that put pressure on the injection sites, such as helmets, caps, hats, or headbands</li><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for up to 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately </li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “bump” for about a week</li></ul>', NULL, NULL);

INSERT INTO treatments (id, category_id, slug, title, card_title, excerpt, image, intro_html, body_html, for_women, for_men, has_page, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, title_en, card_title_en, excerpt_en, intro_html_en, body_html_en, seo_title_en, meta_description_en) VALUES
(21, 1, 'tratamietos-de-papada', 'Tratamientos de Papada', NULL, 'Procedimientos estéticos que ayudan a reducir el exceso de grasa submentoniana y mejorar la firmeza de la piel en la zona del cuello y mandíbula. Se pueden aplicar técnicas como lipólisis con enzimas,…', '2025/01/TRATAMIENTOS-DE-PAPADA-RIONEGRO-683x1024.jpg', '<p>Procedimientos estéticos que ayudan a reducir el exceso de grasa submentoniana y mejorar la firmeza de la piel en la zona del cuello y mandíbula. Se pueden aplicar técnicas como lipólisis con enzimas, radiofrecuencia, ultrasonido focalizado (HIFU) o hilos tensores, según las necesidades del paciente. El objetivo es lograr un perfil más definido, estilizado y rejuvenecido sin cirugía</p>', '<p>El tratamiento para reducir la papada puede variar dependiendo de la causa y la severidad del problema </p>
<p><strong>CON ENZIMAS</strong></p>
<p>Esta, consiste en microinyecciones de diferentes enzimas que son infiltradas en el tejido adiposo a nivel de la papada. </p>
<p>Las enzimas son moléculas de naturaleza proteica que existen de forma natural en nuestro cuerpo y que mantienen el 100% de sus propiedades alcanzando los más altos estándares de pureza.</p>
<p>Al combinarlas, se obtiene un tratamiento altamente efectivo para reducir significativamente la grasa acumulada en zonas específicas.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Armonización facial </li></ul>
<ul><li>Perfilación facial </li></ul>
<ul><li>Papada </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona a tratar el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>no estar tomando anticoagulantes</li></ul>
<ul><li>embarazo o lactancia</li></ul>
<ul><li>infección cutánea activa</li></ul>
<ul><li>alergias</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>tomar abundante agua </li></ul>
<ul><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li><li>Realizar los masajes post indicados por la médico tratante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li></ul>
<p><strong>CON CRISTAL ICE LIPO </strong></p>
<p>Es un tratamiento dermatológico no invasivo, cuyo objetivo es destruir las células grasas (adiposos) bajando su temperatura para que se descompongan y sean eliminadas, sin dañar el resto de las células de la piel. Las temperaturas utilizadas son por debajo de los ceros grados. sin cirugías ni incapacidades </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con exceso de grasa localizada </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener aplicados ningún tipo de cremas en la zona a tratar el día de la sesión</li><li>Asistir con topa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>6/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o en proceso de lactancia</li><li>No es recomendable en menores de edad </li><li>Personas con enfermedades cardiovasculares </li><li>Personas con enfermedad de Raynaud</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener buena hidratación (8 a 10 vasos de agua al día)</li><li>Tener un estilo de vida saludable, incluyendo una dieta balanceada y nutricional</li><li>Masajear el área tratada dos o tres veces al día con el método de “palpate-roll” durante la primera semana después del tratamiento</li><li>Hacer ejercicio diariamente (mínimo 30 minutos de caminata diarios)</li><li>Evitar el consumo del alcohol y cae durante el proceso de drenaje linfático. También se recomienda combinar otros tipos de tratamiento, como drenaje linfático, masaje de drenaje </li><li>Realizar los masajes post indicados por la médico tratante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Dolor del teiido muscular </li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>sensación de entumecimiento en las áreas tratadas</li><li>Quemadura o congelamiento</li><li>Hiperpigmentación o manchas</li></ul>', 1, 0, 1, 0, 1, 210, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Double Chin Treatments', NULL, 'Aesthetic procedures that help reduce excess submental fat and improve skin firmness in the neck and jawline area. Techniques such as enzyme lipolysis,…', '<p>Aesthetic procedures that help reduce excess submental fat and improve skin firmness in the neck and jawline area. Techniques such as enzyme lipolysis, radiofrequency, focused ultrasound (HIFU), or thread lifts may be used, depending on the patient''s needs. The goal is a more defined, refined, and rejuvenated profile without surgery.</p>', '<p>Treatment to reduce a double chin may vary depending on the cause and severity of the problem. </p>
<p><strong>WITH ENZYMES</strong></p>
<p>This treatment consists of micro-injections of different enzymes that are infiltrated into the fatty tissue of the double chin. </p>
<p>Enzymes are protein molecules that occur naturally in our body; they retain 100% of their properties and meet the highest standards of purity.</p>
<p>Combining them results in a highly effective treatment to significantly reduce fat accumulated in specific areas.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Facial harmonization </li></ul>
<ul><li>Facial contouring </li></ul>
<ul><li>Double chin </li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not apply any creams to the treatment area on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Current use of anticoagulants</li></ul>
<ul><li>Pregnancy or breastfeeding</li></ul>
<ul><li>Active skin infection</li></ul>
<ul><li>Allergies</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Drink plenty of water </li></ul>
<ul><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li><li>Perform the post-treatment massages prescribed by your treating physician </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li></ul>
<p><strong>WITH CRISTAL ICE LIPO </strong></p>
<p>It is a non-invasive dermatological treatment whose goal is to destroy fat cells (adipocytes) by lowering their temperature so that they break down and are eliminated, without damaging the other skin cells. The temperatures used are below 0 °C, with no surgery and no downtime. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with excess localized fat </li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not apply any creams to the treatment area on the day of the session</li><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>6/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding</li><li>Not recommended for minors </li><li>People with cardiovascular disease </li><li>People with Raynaud''s disease</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Stay well hydrated (8 to 10 glasses of water a day)</li><li>Maintain a healthy lifestyle, including a balanced and nutritious diet</li><li>Massage the treated area two or three times a day using the “palpate-roll” method during the first week after treatment</li><li>Exercise daily (at least 30 minutes of walking per day)</li><li>Avoid alcohol and coffee during the lymphatic drainage process. Combining other types of treatment, such as lymphatic drainage or drainage massage, is also recommended </li><li>Perform the post-treatment massages prescribed by your treating physician </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Muscle tissue pain </li><li>Itching</li><li>Swelling</li><li>Small bruises</li><li>Numbness in the treated areas</li><li>Burns or frostbite</li><li>Hyperpigmentation or dark spots</li></ul>', NULL, NULL),
(22, 1, 'tratamientos-para-cuello', 'Tratamientos para Cuello', NULL, 'Procedimientos estéticos que mejoran la firmeza, textura y apariencia de la piel del cuello. Se aplican técnicas como radiofrecuencia, ultrasonido focalizado (HIFU), bioestimulación con factores regenerativos, hilos…', '2025/01/TRATAMIENTOS-PARA-CUELLO-RIONEGRO-1024x683.jpg', '<p>Procedimientos estéticos que mejoran la firmeza, textura y apariencia de la piel del cuello. Se aplican técnicas como radiofrecuencia, ultrasonido focalizado (HIFU), bioestimulación con factores regenerativos, hilos tensores o rellenos con ácido hialurónico, según las necesidades del paciente. El objetivo es reducir la flacidez, suavizar líneas horizontales y lograr un cuello más estilizado y rejuvenecido.</p>', '<p>Existen varios tratamietnos para mejorar la apariencia y el contorno del cuello, dependiendo de las preocupaciones especificas como la flacidez, arrugas, líneas finas y otros signos de envejecimiento </p>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez</p>
<p>Activa el colágeno y elastina de la zona tratada para obtener piel firme y tensa.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez en cuello</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras</li></ul>
<p><strong>CON ENDYMED</strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada ayudando a lograr la retracción y el tensado de la piel, mejorar su calidad y grosor y disminuir la flacidez”.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Para pacientes tengan flacidez en cuello</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona ni depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento</li><li>Pequeñas costras </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>hiperpigmentación post inflamatoria </li></ul>
<p><strong>CON CONTOUR SHAPE</strong></p>
<p>El Contour Shape es un equipo muy completo que usa 4 tecnologías diferentes, Radiofrecuencia Bipolar, Infrarrojo, Endermología y vacumterapia, éstas diferentes tecnologías trabajan en conjunto para lograr la reducción del espesor de la célula grasa consiguiendo una notable mejoría en la flacidez en cuello.</p>
<p>¡¡La formación de colágeno logra mejorar la flacidez cuello! </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez en cuello</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos por zona </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON TOXINA BOTULÍNICA </strong></p>
<p>Se puede aplicar toxina botulínica en la zona del cuello para suavizar las líneas de expresión y arrugas verticales que aparecen con la edad </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>disminuir la tensión y relajar los músculos que nos generan las arrugas es el cuello.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y Lactancia.</li><li>Trastornos neuromusculares</li><li>Uso de antibióticos de tipo aminoglucósidos</li><li>Aplicación reciente, 4 meses previos.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No hacer deporte durante 24 horas después de su aplicación </li></ul>
<ul><li>Evitar el sol </li></ul>
<ul><li>No tocar ni masajear la zona </li></ul>
<ul><li>No acostarse en las próximas 4 horas después de la aplicación </li></ul>
<ul><li>No realizar ejercicio físico intenso </li></ul>
<ul><li>Evitar gesticulación brusca</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li><ul><li>Eritema (rojez)</li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li></ul>
<ul><li>Dolor en la zona de punción</li></ul>
<p><strong>CON ÁCIDO HIALURÓNICO</strong></p>
<p>las inyecciones de ácido hialurónico pueden ser utilizadas para hidratar y rellenar líneas finas y arrugas del cuello mejorando así su apariencia </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Arrugas.</li><li>Líneas de expresión.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona a tratar el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 a 40 minutos, dependiendo de la zona a tratar</p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo y lactancia.</li><li>Trastornos neuromusculares</li><li>Aplicación reciente, 4 meses previos.</li><li>Alergias </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar accesorios que hagan presión en los sitios de punción como: cascos, gorros, sombreros, o balacas</li><li>No usar cremas en casa, el día de la aplicación</li><li>No exposición solar directa hasta un 10 día después del tratamiento</li><li>No tocar ni masajear la zona de inyección.</li><li>En caso de morado o zonas blanquecinas avisar inmediatamente a su médico </li><li>evitar las saunas y los baños turcos</li><li>evitar el consumo de alcohol, y no tomar aspirinas ni antiinflamatorios</li><li>no realizar ejercicio por 24 horas </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Puede producirse alguna asimetría en la cara ya que la base del propio rostro es asimétrico. </li><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Puede notar la presencia de algún «bultito» durante aproximadamente una semana</li></ul>', 1, 0, 1, 0, 1, 220, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Neck Treatments', NULL, 'Aesthetic procedures that improve the firmness, texture, and appearance of the skin on the neck. Techniques such as radiofrequency, focused ultrasound (HIFU), biostimulation with regenerative factors, thread…', '<p>Aesthetic procedures that improve the firmness, texture, and appearance of the skin on the neck. Techniques such as radiofrequency, focused ultrasound (HIFU), biostimulation with regenerative factors, thread lifts, or hyaluronic acid fillers are used, depending on the patient''s needs. The goal is to reduce skin laxity, soften horizontal lines, and achieve a more refined, rejuvenated neck.</p>', '<p>There are several treatments to improve the appearance and contour of the neck, depending on specific concerns such as skin laxity, wrinkles, fine lines, and other signs of aging. </p>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the impaired cellular mechanisms responsible for various aesthetic concerns, such as skin laxity.</p>
<p>It activates collagen and elastin in the treated area for firm, tight skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with neck skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Arrive with clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the treatment area </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Maintain a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not manipulate the area or put it in contact with cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, warmth, persistent redness, scabs, or linear marks in the area, contact and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs</li></ul>
<p><strong>WITH ENDYMED</strong></p>
<p>EndyMed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deeper layers of the skin. The new skin generated through collagen production gradually replaces the affected skin, helping to retract and tighten the skin, improve its quality and thickness, and reduce skin laxity.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>For patients with neck skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Do not tan for at least 4 weeks before the treatment </li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>5/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If peeling occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>Use a healing ointment </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness</li><li>Small scabs </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Post-inflammatory hyperpigmentation </li></ul>
<p><strong>WITH CONTOUR SHAPE</strong></p>
<p>Contour Shape is a very comprehensive device that uses 4 different technologies: bipolar radiofrequency, infrared, endermology, and vacuum therapy. These technologies work together to reduce the thickness of fat cells, achieving a noticeable improvement in neck skin laxity.</p>
<p>Collagen formation helps improve neck skin laxity! </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with neck skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes per area </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise regularly </li></ul>
<ul><li>Maintain a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH BOTULINUM TOXIN </strong></p>
<p>Botulinum toxin can be applied to the neck area to soften the expression lines and vertical wrinkles that appear with age. </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Reducing tension and relaxing the muscles that cause wrinkles in the neck.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Use of aminoglycoside antibiotics</li><li>Recent application (within the previous 4 months).</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not play sports for 24 hours after the application </li></ul>
<ul><li>Avoid the sun </li></ul>
<ul><li>Do not touch or massage the area </li></ul>
<ul><li>Do not lie down for 4 hours after the application </li></ul>
<ul><li>Avoid strenuous physical exercise </li></ul>
<ul><li>Avoid sudden, exaggerated facial expressions</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li><ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li></ul>
<ul><li>Pain at the injection site</li></ul>
<p><strong>WITH HYALURONIC ACID</strong></p>
<p>Hyaluronic acid injections can be used to hydrate and fill fine lines and wrinkles on the neck, thereby improving its appearance. </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Wrinkles.</li><li>Expression lines.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the treatment area on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 to 40 minutes, depending on the treatment area</p>
<p><strong>PAIN: </strong>3/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy and breastfeeding.</li><li>Neuromuscular disorders</li><li>Recent application (within the previous 4 months).</li><li>Allergies </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not wear accessories that put pressure on the injection sites, such as helmets, caps, hats, or headbands</li><li>Do not use creams at home on the day of the application</li><li>No direct sun exposure for up to 10 days after the treatment</li><li>Do not touch or massage the injection area.</li><li>If you notice bruising or whitish areas, notify your doctor immediately </li><li>Avoid saunas and steam rooms</li><li>Avoid alcohol, and do not take aspirin or anti-inflammatory drugs</li><li>Do not exercise for 24 hours </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical. </li><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “bump” for about a week</li></ul>', NULL, NULL),
(23, 1, 'tratamientos-para-escote', 'Tratamientos para Escote', NULL, 'Procedimientos estéticos que mejoran la textura, firmeza y apariencia de la piel en la zona del escote. Se aplican técnicas como bioestimulación con factores regenerativos, ácido hialurónico, láser, luz pulsada…', '2025/01/TRATAMIENTO-DE-ESCOTE-RIONEGRO-683x1024.jpg', '<p>Procedimientos estéticos que mejoran la textura, firmeza y apariencia de la piel en la zona del escote. Se aplican técnicas como bioestimulación con factores regenerativos, ácido hialurónico, láser, luz pulsada intensa (IPL) y radiofrecuencia, que ayudan a reducir arrugas finas, manchas solares y flacidez. El resultado es una piel más luminosa, uniforme y juvenil.</p>', '<p>El escote es una zona muy visible y delicada que también pude mostrar signos de envejecimiento, como arrugas, manchas solares y perdida de elasticidad</p>
<p><strong>CON LÁSER DE CO2 </strong></p>
<p>El láser de co2 emite un haz de luz láser que penetra profundamente en la piel, creando micro columnas de tratamiento que eliminan las capas superficiales dañadas y estimula la producción de colágeno en las capas mas profundas. Esto ayuda a mejorar la textura de la piel, reducir las arrugas finas, suavizar las líneas de expresión, y tratar problemas como manchas solares, cicatrices y pigmentación irregular</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes con foto envejecimiento en escote</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<ul><li>informar sobre medicamentos que se están tomando para verificar su fotosensibilidad </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>piel tirante </li></ul>
<ul><li>enrojecimiento </li></ul>
<ul><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON PEELING </strong></p>
<p>El peeling para escote es un tratamiento estético que se utiliza para mejorar la textura de la piel, tratar manchas, reducir pequeñas arrugas, promover la renovación celular en esta área expuesta. </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes con foto envejecimiento en escote </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Suspender el uso de retinoides</li><li>Evitar exposición al sol </li><li>Suspender el uso de exfoliantes y ácidos</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>2/10 <strong><br></strong><strong><br></strong><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Infecciones cutáneas activas </li><li>Heridas abiertas </li><li>Sensibilidad cutánea extrema</li><li>Embarazo y lactancia</li><li>Exposición reciente al sol </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Hidratar la piel</li><li>Protección solar</li><li>Evitar aplicar irritantes </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picor y ardor </li><li>Sensibilidad </li><li>Descamación</li><li>Sequedad </li><li>Inflamación</li></ul>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez</p>
<p>Activa el colágeno y elastina de la zona tratada para obtener piel firme y tensa.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean mejorar la apariencia de la zona del escote </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras</li></ul>
<p><strong>CON ENDYMED</strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada ayudando a lograr la retracción y el tensado de la piel, mejorar su calidad y grosor y disminuir la flacidez”.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean mejorar la apariencia de la zona del escote </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona ni depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento</li><li>Pequeñas costras </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>hiperpigmentación post inflamatoria</li></ul>', 1, 0, 1, 0, 1, 230, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Décolletage Treatments', NULL, 'Aesthetic procedures that improve the texture, firmness, and appearance of the skin in the décolletage area. Techniques such as biostimulation with regenerative factors, hyaluronic acid, laser, intense pulsed…', '<p>Aesthetic procedures that improve the texture, firmness, and appearance of the skin in the décolletage area. Techniques such as biostimulation with regenerative factors, hyaluronic acid, laser, intense pulsed light (IPL), and radiofrequency are used to help reduce fine wrinkles, sun spots, and skin laxity. The result is brighter, more even, youthful-looking skin.</p>', '<p>The décolletage is a very visible and delicate area that can also show signs of aging, such as wrinkles, sun spots, and loss of elasticity.</p>
<p><strong>WITH CO2 LASER </strong></p>
<p>The CO2 laser emits a beam of laser light that penetrates deep into the skin, creating treatment micro-columns that remove damaged surface layers and stimulate collagen production in the deeper layers. This helps improve skin texture, reduce fine wrinkles, soften expression lines, and treat concerns such as sun spots, scars, and uneven pigmentation.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with photoaging on the décolletage</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<ul><li>Tell us about any medications you are taking so we can check for photosensitivity </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10 – topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If peeling occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing ointment as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Tight-feeling skin </li></ul>
<ul><li>Redness </li></ul>
<ul><li>Itching</li><li>Swelling</li><li>Peeling </li><li>Irritation </li></ul>
<p><strong>WITH A PEEL </strong></p>
<p>A décolletage peel is an aesthetic treatment used to improve skin texture, treat dark spots, reduce small wrinkles, and promote cell renewal in this exposed area. </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with photoaging on the décolletage </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Stop using retinoids</li><li>Avoid sun exposure </li><li>Stop using exfoliants and acids</li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>2/10 <strong><br></strong><strong><br></strong><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active skin infections </li><li>Open wounds </li><li>Extreme skin sensitivity</li><li>Pregnancy and breastfeeding</li><li>Recent sun exposure </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Moisturize the skin</li><li>Sun protection</li><li>Avoid applying irritants </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching and burning </li><li>Sensitivity </li><li>Peeling</li><li>Dryness </li><li>Swelling</li></ul>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the impaired cellular mechanisms responsible for various aesthetic concerns, such as skin laxity.</p>
<p>It activates collagen and elastin in the treated area for firm, tight skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to improve the appearance of the décolletage area </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Arrive with clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the treatment area </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Maintain a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not manipulate the area or put it in contact with cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, warmth, persistent redness, scabs, or linear marks in the area, contact and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs</li></ul>
<p><strong>WITH ENDYMED</strong></p>
<p>EndyMed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deeper layers of the skin. The new skin generated through collagen production gradually replaces the affected skin, helping to retract and tighten the skin, improve its quality and thickness, and reduce skin laxity.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to improve the appearance of the décolletage area </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Do not tan for at least 4 weeks before the treatment </li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>5/10 – topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If peeling occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>Use a healing ointment </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness</li><li>Small scabs </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Post-inflammatory hyperpigmentation</li></ul>', NULL, NULL),
(24, 2, 'clean-skin-pro', 'Clean Skin Pro', NULL, 'Es un tratamiento que utiliza la tecnología de vanguardia para mejorar la salud y apariencia de la piel. Se basa en el uso de técnicas y dispositivos diseñados para limpiar, exfoliar y rejuvenecer la piel.', '2025/10/CLEAR-SKIN-PRO-683x1024.jpg', '<p>Es un tratamiento que utiliza la tecnología de vanguardia para mejorar la salud y apariencia de la piel. Se basa en el uso de técnicas y dispositivos diseñados para limpiar, exfoliar y rejuvenecer la piel. </p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Esta indicado para personas que buscan mejorar la apariencia y salud de su piel a través de una limpieza facial profunda.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Evitar el uso de retinoides</li><li>Asistir sin maquillaje en la zona a tratar</li><li>Informar sobre alergias </li><li>Evitar el alcohol</li></ul>
<p><strong>DURACIÓN:</strong>1 hora</p>
<p><strong>DOLOR:</strong>2/10</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Infecciones activas</li></ul>
<ul><li>Enfermedades de la piel </li></ul>
<ul><li>Alergias a productos </li></ul>
<ul><li>embarazo y lactancia</li></ul>
<ul><li>Condiciones médicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Utilizar protector solar</li><li>No exponerse al sol directo</li><li>No maquillar la piel las siguientes 24 horas después de realizado el tratamiento</li><li>No exponerse a zonas húmedas (turco, sauna, jacuzzi y piscina)</li><li>No realizar depilación con ceras en la zona facial el mismo día</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación </li></ul>
<ul><li>Enrojecimiento </li></ul>
<ul><li>Molestias</li></ul>
<ul><li>Descamación</li></ul>', 1, 0, 1, 1, 1, 240, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Clean Skin Pro', NULL, 'A treatment that uses cutting-edge technology to improve the health and appearance of the skin. It is based on techniques and devices designed to cleanse, exfoliate, and rejuvenate the skin.', '<p>A treatment that uses cutting-edge technology to improve the health and appearance of the skin. It is based on techniques and devices designed to cleanse, exfoliate, and rejuvenate the skin. </p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>It is indicated for people looking to improve the appearance and health of their skin through a deep facial cleansing.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Avoid using retinoids</li><li>Arrive with no makeup on the treatment area</li><li>Tell us about any allergies </li><li>Avoid alcohol</li></ul>
<p><strong>DURATION:</strong> 1 hour</p>
<p><strong>PAIN:</strong> 2/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active infections</li></ul>
<ul><li>Skin conditions </li></ul>
<ul><li>Allergies to products </li></ul>
<ul><li>Pregnancy and breastfeeding</li></ul>
<ul><li>Medical conditions </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Use sunscreen</li><li>Avoid direct sun exposure</li><li>Do not wear makeup for 24 hours after the treatment</li><li>Avoid humid environments (steam room, sauna, hot tub, and swimming pool)</li><li>Do not wax the face on the same day</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling </li></ul>
<ul><li>Redness </li></ul>
<ul><li>Discomfort</li></ul>
<ul><li>Peeling</li></ul>', NULL, NULL),
(25, 2, 'peeling', 'Peeling', NULL, 'El peeling es un tratamiento estético que exfolia profundamente la piel para mejorar su apariencia, eliminar imperfecciones y estimular la regeneración celular. Puede realizarse con sustancias químicas, mecánicas o…', '2025/01/PEELINGS-Y-MASCARILLAS-RIONEGRO-1024x683.jpg', '<p>El peeling es un tratamiento estético que exfolia profundamente la piel para mejorar su apariencia, eliminar imperfecciones y estimular la regeneración celular. Puede realizarse con sustancias químicas, mecánicas o naturales, y existen distintos tipos según la profundidad y el objetivo del tratamiento.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>pacientes con acné</li><li>pacientes con pigmentaciones</li><li>pacientes con cicatrices de acné</li><li>pacientes con textura irregular de la piel</li><li>pacientes con piel opaca y poros dilatados.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Suspender el uso de retinoides</li><li>Evitar exposición al sol </li><li>Suspender el uso de exfoliantes y ácidos</p>
<p></li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>2/10 <strong><br></strong><strong><br></strong><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Infecciones cutáneas activas </li><li>Heridas abiertas </li><li>Sensibilidad cutánea extrema</li><li>Embarazo y lactancia</li><li>Exposición reciente al sol </li></ul>
<p><strong>CUIDADOS POSTERIORES: </strong></p>
<ul><li>Hidratar la piel</li><li>Protección solar</li><li>Evitar aplicar irritantes </p>
<p></li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li></ul>
<ul><li>Picor y ardor </li></ul>
<ul><li>Sensibilidad </li></ul>
<ul><li>Descamación</li></ul>
<ul><li>Sequedad </li></ul>
<ul><li>Inflamación</li></ul>', 1, 1, 1, 0, 1, 250, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Peeling', NULL, 'A peel is an aesthetic treatment that deeply exfoliates the skin to improve its appearance, remove imperfections and stimulate cell regeneration. It can be performed with chemical, mechanical or…', '<p>A peel is an aesthetic treatment that deeply exfoliates the skin to improve its appearance, remove imperfections and stimulate cell regeneration. It can be performed with chemical, mechanical or natural agents, and there are different types depending on the depth and goal of the treatment.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with acne</li><li>Patients with pigmentation</li><li>Patients with acne scars</li><li>Patients with uneven skin texture</li><li>Patients with dull skin and enlarged pores.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Stop using retinoids</li><li>Avoid sun exposure </li><li>Stop using exfoliants and acids</p>
<p></li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>2/10 <strong><br></strong><strong><br></strong><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Active skin infections </li><li>Open wounds </li><li>Extremely sensitive skin</li><li>Pregnancy and breastfeeding</li><li>Recent sun exposure </li></ul>
<p><strong>AFTERCARE: </strong></p>
<ul><li>Keep the skin moisturized</li><li>Sun protection</li><li>Avoid applying irritating products </p>
<p></li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li></ul>
<ul><li>Itching and burning </li></ul>
<ul><li>Sensitivity </li></ul>
<ul><li>Flaking</li></ul>
<ul><li>Dryness </li></ul>
<ul><li>Inflammation</li></ul>', NULL, NULL),
(26, 2, 'mascarillas', 'Mascarillas', NULL, 'Son tratamientos tópicos que se aplican sobre la piel del rostro para proporcionar beneficios específicos, dependiendo de los ingredientes y la formulación.', '2025/01/PEELINGS-Y-MASCARILLAS-RIONEGRO-1024x683.jpg', '<p>Son tratamientos tópicos que se aplican sobre la piel del rostro para proporcionar beneficios específicos, dependiendo de los ingredientes y la formulación.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Las mascarillas están indicadas para una amplia variedad de personas y su uso depende de las características y necesidades específicas de la piel<strong>.</strong></li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir sin maquillaje</li></ul>
<p><strong>DURACIÓN:</strong>30 minutos</p>
<p><strong>DOLOR: </strong>0 /10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Alergia a productos</li><li>Hipersensibilidad</li><li>Enfermedades de la piel</li><li>Heridas abiertas <strong></p>
<p></strong></li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Aplicar protección solar</li></ul>
<ul><li>Aplicar crema hidratante </li></ul>
<ul><li>Evitar el uso de productos irritantes</li></ul>
<ul><li>No tocarse el rostro</li></ul>
<ul><li>Evitar el maquillaje inmediato</li></ul>
<p><strong>EFECTOS SECUNDARIOS: </strong></p>
<ul><li>Enrojecimiento</li></ul>
<ul><li>Tirantez</li></ul>
<ul><li>Irritación </li><li>Sensibilidad</li></ul>', 1, 1, 1, 0, 1, 260, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Masks', NULL, 'These are topical treatments applied to the skin of the face to provide specific benefits, depending on their ingredients and formulation.', '<p>These are topical treatments applied to the skin of the face to provide specific benefits, depending on their ingredients and formulation.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Facial masks are suitable for a wide variety of people, and their use depends on the specific characteristics and needs of the skin<strong>.</strong></li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Come to your appointment without makeup</li></ul>
<p><strong>DURATION:</strong> 30 minutes</p>
<p><strong>PAIN: </strong>0/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Allergy to the products</li><li>Hypersensitivity</li><li>Skin conditions</li><li>Open wounds <strong></p>
<p></strong></li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen</li></ul>
<ul><li>Apply moisturizer </li></ul>
<ul><li>Avoid using irritating products</li></ul>
<ul><li>Avoid touching your face</li></ul>
<ul><li>Avoid applying makeup right away</li></ul>
<p><strong>SIDE EFFECTS: </strong></p>
<ul><li>Redness</li></ul>
<ul><li>Tightness</li></ul>
<ul><li>Irritation </li><li>Sensitivity</li></ul>', NULL, NULL),
(27, 2, 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima', 'Despigmentación de Zonas Delicadas', 'Despigmentación en Zonas Delicadas (codos, rodillas, entrepiernas, axilas y zona íntima)', 'La despigmentación de zonas delicadas como codos, rodillas, entrepiernas, axilas y zona íntima busca aclarar la piel oscurecida por factores como fricción, depilación, hormonas o genética, mediante tratamientos…', '2025/01/DESPIGMENTACION-DE-ZONAS-DELICADAS-RIONEGRO-684x1024.jpg', '<p>La despigmentación de zonas delicadas como codos, rodillas, entrepiernas, axilas y zona íntima busca aclarar la piel oscurecida por factores como fricción, depilación, hormonas o genética, mediante tratamientos seguros y específicos para cada área.</p>', '<p>Los tratamientos para despigmentar zonas delicadas pueden variar dependiendo de la causa de la pigmentación</p>
<p><strong>CON LÁSER CO2 </strong></p>
<p>Es una tecnología que utiliza una técnica fraccionada que produce micro perforación de la piel hasta llegar a capas profundas y permite una rápida recuperación del paciente, a nivel superficial mejora las manchas o pigmentaciones debido a que elimina la primera capa de la piel y a nivel profundo produce una retracción del colágeno aumentando la firmeza de la piel y obteniendo un efecto de rejuvenecimiento cutáneo </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con zona íntima oscura o pigmentada</li><li>Pacientes con manchas en rodillas, codos, axilar o entrepierna </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos depende de la zona </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li><li>No exponer la zona tratada al sol durante 10 días</li><li>No piscinas, turcos, sauna o jacuzzi </li><li>Suspender cremas por 10 días, excepto el protector solar (codos, rodillas) </li><li>Uso de hidratante solo si la doctora lo indica </li><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li><li>Uso de cicatrizanter 5 días después de la sesión </li><li>En caso de descamación lavar y secar a toques no bruscamente</li><li>No rascarse la zona tratada </li><li>No rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li><li>No broncearse </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Piel tirante </li><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON PEELING</strong></p>
<p>El peeling químico es un tratamiento seguro que ayuda eliminando la primara capa de manera controlada disminuyendo las manchas o pigmentos en la piel. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con zona íntima oscura o pigmentada</li><li>Pacientes con manchas en rodillas, codos, axilar o entrepierna </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Antecedentes de cáncer </li><li>hipersensibilidad</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Embarazo o lactancia</li><li>Tratamientos con isotetrinoina (hasta 6 meses después de la ultima toma) </li><li>Medicamento que generen fotosensibilidad </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li><li>No exponer la zona tratada al sol durante 10 días</li><li>No piscinas, turcos, sauna o jacuzzi </li><li>Suspender cremas por 5 días </li><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li><li>En caso de descamación lavar y secar a toques no bruscamente</li><li>No rascarse la zona tratada </li><li>No rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li><li>No broncearse </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Piel tirante </li><li>Enrojecimiento </li><li>Picazón</li><li>Descamación</li><li>Irritación </li><li>Reacciones alérgicas</li></ul>', 1, 0, 1, 0, 1, 270, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Depigmentation of Delicate Areas', 'Depigmentation of Delicate Areas (Elbows, Knees, Inner Thighs, Underarms and Intimate Area)', 'Depigmentation of delicate areas such as the elbows, knees, inner thighs, underarms and intimate area aims to lighten skin that has darkened due to factors such as friction, hair removal, hormones or genetics, using treatments…', '<p>Depigmentation of delicate areas such as the elbows, knees, inner thighs, underarms and intimate area aims to lighten skin that has darkened due to factors such as friction, hair removal, hormones or genetics, using safe treatments tailored to each area.</p>', '<p>Treatments to lighten delicate areas may vary depending on the cause of the pigmentation</p>
<p><strong>WITH CO2 LASER </strong></p>
<p>This technology uses a fractional technique that creates micro-perforations in the skin, reaching the deeper layers while allowing a quick recovery. At the surface level, it improves dark spots and pigmentation by removing the top layer of the skin; at a deeper level, it causes collagen contraction, increasing skin firmness and producing a skin-rejuvenating effect </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with a darkened or pigmented intimate area</li><li>Patients with dark spots on the knees, elbows, underarms or inner thighs </li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li><li>Let us know about any medications you are taking so we can check for photosensitivity</li><li>Avoid tanning for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>60 minutes, depending on the area </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li><li>Do not expose the treated area to the sun for 10 days</li><li>No swimming pools, steam rooms, saunas or hot tubs </li><li>Stop using creams for 10 days, except sunscreen (elbows, knees) </li><li>Use moisturizer only if the doctor recommends it </li><li>Do not use any creams that have not been recommended by the doctor </li><li>Use a healing cream 5 days after the session </li><li>If flaking occurs, wash gently and pat dry; do not rub</li><li>Do not scratch the treated area </li><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li><li>Do not tan </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Skin tightness </li><li>Redness </li><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<p><strong>WITH CHEMICAL PEEL</strong></p>
<p>A chemical peel is a safe treatment that removes the top layer of the skin in a controlled way, reducing dark spots and pigmentation. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with a darkened or pigmented intimate area</li><li>Patients with dark spots on the knees, elbows, underarms or inner thighs </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Avoid tanning for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>History of cancer </li><li>Hypersensitivity</li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Pregnancy or breastfeeding</li><li>Isotretinoin treatment (up to 6 months after the last dose) </li><li>Medications that cause photosensitivity </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li><li>Do not expose the treated area to the sun for 10 days</li><li>No swimming pools, steam rooms, saunas or hot tubs </li><li>Stop using creams for 5 days </li><li>Do not use any creams that have not been recommended by the doctor </li><li>If flaking occurs, wash gently and pat dry; do not rub</li><li>Do not scratch the treated area </li><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li><li>Do not tan </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Skin tightness </li><li>Redness </li><li>Itching</li><li>Flaking</li><li>Irritation </li><li>Allergic reactions</li></ul>', NULL, NULL),
(28, 6, 'retiro-de-lesiones-cutaneas', 'Retiro de Lesiones Cutáneas', NULL, 'Este procedimiento se realiza con nuestro equipo PLASMAGE es un aparato de medicina estética y dermatológica de energía fraccionada de plasma para numerosos tratamientos no quirúrgicos Se trata de un tratamiento muy…', '2025/01/RETIRO-DE-LESIONES-CUTANEAS-RIONEGRO-1024x683.jpg', '<p>Este procedimiento se realiza con nuestro equipo PLASMAGE es un aparato de medicina estética y dermatológica de energía fraccionada de plasma para numerosos tratamientos no quirúrgicos</p>
<p>Se trata de un tratamiento muy seguro, se actúa en la epidermis y no se pasa a papila dérmica a salvo que el médico lo requiera retirando lesiones cutáneas</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Xantelasma</li><li>Lunares</li><li>Verrugas</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en el rostro el día de la sesión</li><li>Informar de cualquier medicamento que este tomando para verificar la fotosensibilidad</li></ul>
<p><strong>DURACIÓN: </strong>20 min </p>
<p><strong>DOLOR: </strong>3/10 anestesia local </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>aplicar cicatrizante en la zona trata </li></ul>
<ul><li>no retirar la costra bruscamente dejar que caiga sola</li></ul>
<ul><li>aplicar protector solar </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>Hiperpigmentación o manchas</li></ul>', 1, 1, 1, 0, 1, 280, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Skin Lesion Removal', NULL, 'This procedure is performed with our PLASMAGE device, an aesthetic and dermatological medical device that uses fractional plasma energy for numerous non-surgical treatments. It is a very…', '<p>This procedure is performed with our PLASMAGE device, an aesthetic and dermatological medical device that uses fractional plasma energy for numerous non-surgical treatments.</p>
<p>It is a very safe treatment that removes skin lesions by working on the epidermis, without reaching the dermal papilla unless the physician deems it necessary.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Xanthelasma</li><li>Moles</li><li>Warts</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to your face on the day of the session</li><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<p><strong>DURATION: </strong>20 min </p>
<p><strong>PAIN: </strong>3/10, with local anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Apply a healing cream to the treated area </li></ul>
<ul><li>Do not pick off the scab; let it fall off on its own</li></ul>
<ul><li>Apply sunscreen </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area, to avoid pigmentation or scarring </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Minor bruising</li><li>Hyperpigmentation or dark spots</li></ul>', NULL, NULL),
(29, 2, 'skin-luminous', 'Skin Luminous', NULL, 'El tratamiento estético “Skin Luminous” o “Luminous Face” se basa en la activación de cinco puntos estratégicos del rostro mediante infiltraciones de ácido hialurónico para devolverle luminosidad, volumen y juventud…', '2025/01/SKIN-LUMIONOUS-RIONEGRO-683x1024.jpg', '<p>El tratamiento estético “Skin Luminous” o “Luminous Face” se basa en la activación de cinco puntos estratégicos del rostro mediante infiltraciones de ácido hialurónico para devolverle luminosidad, volumen y juventud sin cirugía.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que tiene un evento y quieren lucir su piel radiante </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>45 minutos </p>
<p><strong>DOLOR: </strong>1/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>uso de protector solar </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li></ul>', 1, 1, 1, 0, 1, 290, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Skin Luminous', NULL, 'The “Skin Luminous” or “Luminous Face” aesthetic treatment is based on activating five strategic points of the face with hyaluronic acid injections to restore radiance, volume and youthfulness…', '<p>The “Skin Luminous” or “Luminous Face” aesthetic treatment is based on activating five strategic points of the face with hyaluronic acid injections to restore radiance, volume and youthfulness without surgery.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with an upcoming event who want radiant-looking skin </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>45 minutes </p>
<p><strong>PAIN: </strong>1/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Use sunscreen </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li></ul>', NULL, NULL),
(30, 2, 'tratamientos-de-acne', 'Tratamientos de Acné', NULL, 'Los tratamientos para controlar el acne pueden variar desde el cuidado diario hasta tratamientos con diferentes tecnologías, dependiendo de la gravedad del acne.', '2025/01/TRATAMIENTOS-DE-ACNE-RIONEGRO-683x1024.jpg', '<p>Los tratamientos para controlar el acne pueden variar desde el cuidado diario hasta tratamientos con diferentes tecnologías, dependiendo de la gravedad del acne.</p>', '<p><strong>TERAPIA ANTI-ACNE COMPLETO</strong></p>
<p>se realizan diferentes protocolos como Nanopore, Peeling, Spectrum mask e Intradermoterapia con medicamentos indicados buscando tratar tanto la aparición de lesiones de acné como sus secuelas </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con acné activo </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ninguna crema en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes alérgicos </li><li>Pacientes alérgicos al níquel </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 5 días </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta este irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON LÁSER IPL </strong></p>
<p>IPL o Luz Pulsada Intensa ataca a la bacteria que genera el acné más conocido como sebo la cual obstruye los poros. El IPL actúa sobre los vasos sanguíneos que alimentan la glándula sebácea buscando reducir la producción de la grasa sin hacer daño a la piel.</p>
<p>El IPL no solo ayuda a disminuir la generación de grasa, también es bactericida, ayuda a la eliminación del acné activo y atenúa las manchas generadas por el acné </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con acné activo </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de cremas en la zona el día de la sesión</li><li>Evitar broncearse antes del tratamiento, incluye cámaras de bronceo, al menos 4 semanas antes </li></ul>
<p><strong>DURACIÓN: </strong>20-30 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Sensación de calor en la zona </li><li>En caso de que el paciente se mueva brusco puede causar una quemadura leve </li><li>Hiperpigmentación temporal </li><li>Descamación </li><li>Sensibilidad a la luz solar</li></ul>', 1, 1, 1, 0, 1, 300, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Acne Treatments', NULL, 'Acne control treatments can range from daily skin care to treatments with different technologies, depending on the severity of the acne.', '<p>Acne control treatments can range from daily skin care to treatments with different technologies, depending on the severity of the acne.</p>', '<p><strong>COMPLETE ANTI-ACNE THERAPY</strong></p>
<p>Different protocols are performed, such as Nanopore, Peeling, Spectrum mask and intradermal therapy with appropriate medications, aiming to treat both new acne lesions and their aftereffects </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with active acne </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with allergies </li><li>Patients allergic to nickel </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 5 days </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<p><strong>WITH IPL LASER </strong></p>
<p>IPL, or Intense Pulsed Light, targets the acne-causing bacteria and the sebum that clogs pores. IPL acts on the blood vessels that feed the sebaceous glands, aiming to reduce oil production without damaging the skin.</p>
<p>IPL not only helps reduce oil production; it is also bactericidal, helps clear active acne and fades the dark marks left by acne </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with active acne </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li><li>Avoid tanning, including tanning beds, for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>20–30 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>A feeling of warmth in the area </li><li>If the patient moves suddenly, a mild burn may occur </li><li>Temporary hyperpigmentation </li><li>Flaking </li><li>Sensitivity to sunlight</li></ul>', NULL, NULL),
(31, 2, 'tratamientos-de-cicatrices', 'Tratamientos de Cicatrices', NULL, 'Los tratamientos para cicatrices buscan mejorar la apariencia de la piel sin necesidad de cirugía, utilizando tecnologías avanzadas y procedimientos mínimamente invasivos.', '2025/01/TRATAMIENTO-PARA-CICATRICES-RIOENGRO-1024x683.jpg', '<p>Los tratamientos para cicatrices buscan mejorar la apariencia de la piel sin necesidad de cirugía, utilizando tecnologías avanzadas y procedimientos mínimamente invasivos.</p>', '<p><strong>TERAPIA PARA CICATRICES DE ACNE COMPLETO </strong></p>
<p>Tratamiento realizado con diferentes protocolos como Nanopore, Peeling, Spectrum mask con medicamentos indicados para las cicatrices</p>
<p>Es un tratamiento completo que busca tratar las lesiones cicatrizadas de acne hipertróficas (sobre levantadas) y atróficas (hundidas) </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con cicatrices producidas por el acné</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicado en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes alérgicos </li><li>Pacientes alérgicos al níquel </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 5 días </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON LÁSER CO2 </strong></p>
<p>El láser Co2 fraccionado es un sistema de luz que interactúa con la piel, eliminando sus capas más superficiales para renovación de la epidermis y regenerando las capas profundas para tensarla, atenuando la cicatriz; puede usarse en cualquier cicatriz previamente evaluada por la doctora </p>
<p>Adicional a esto el láser de Co2 nos ayuda a mejorar arrugas superficiales, poros, machas superficiales y lentigos solares </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes con cicatrización, esta debe ser evaluada por la doctora </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<ul><li>informar sobre medicamentos que se están tomando para verificar su fotosensibilidad </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>piel tirante </li></ul>
<ul><li>enrojecimiento </li></ul>
<ul><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON ENDYMED </strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada; puede usarse en cualquier cicatriz previamente evaluada por la doctora </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con cicatrices de acné </li><li>Pacientes con cicatrices por traumas </li></ul>
<ul><li>Pacientes con cicatrices por cirugías</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Evitar bronceo por lo menos 4 semanas antes de la sesión </li><li>No tener aplicad ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>60 minutos depende de la zona a tratar </p>
<p><strong>DOLOR: </strong>5/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Herpes en el área a tratar</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>hiperpigmentación post inflamatoria </li></ul>
<ul><li><strong>CON PLASMAGE </strong></li></ul>
<p>El tratamiento con plasmage funciona creando una serio puntos diminutos en la piel que desencadena una contracción y un rejuvenecimiento instantáneo de las fibras de la piel, remodelador y rejuvenecedor del área tratada, mejorando la textura, el tamaño o profundidad de la cicatriz; también es ideal para cicatrices queloides, Se trata de un tratamiento muy seguro, se actúa en la epidermis y no se pasa a papila dérmica a salvo que el médico lo requiera.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con cicatrices de acné </li><li>Pacientes con cicatrices por traumas </li></ul>
<ul><li>Pacientes con cicatrices por cirugías</li></ul>
<ul><li>Queloide </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos depende de la zona a tratar </p>
<p><strong>DOLOR: </strong>3/10 anestesia local </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes cardiacos</li></ul>
<ul><li>Pacientes con marcapasos </li></ul>
<ul><li>Implantes metálicos </li></ul>
<ul><li>Embarazo o lactancia </li></ul>
<ul><li>Pacientes que reciben tratamientos de coagulación </li></ul>
<ul><li>Piel bronceada</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Mantener la lesión cubierta con fixomull según indicaciones de la doctora y si lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no retirar la costra dejar que caiga por si sola </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante como lo indique la doctora</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Pacientes cardiacos</li></ul>
<ul><li>Pacientes con marcapasos </li></ul>
<ul><li>Implantes metálicos </li></ul>
<ul><li>Embarazo o lactancia </li></ul>
<ul><li>Pacientes que reciben tratamientos de coagulación </li></ul>', 1, 1, 1, 0, 1, 310, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Scar Treatments', NULL, 'Scar treatments aim to improve the appearance of the skin without surgery, using advanced technologies and minimally invasive procedures.', '<p>Scar treatments aim to improve the appearance of the skin without surgery, using advanced technologies and minimally invasive procedures.</p>', '<p><strong>COMPLETE ACNE SCAR THERAPY </strong></p>
<p>A treatment that combines different protocols such as Nanopore, Peeling and Spectrum mask with medications indicated for scars</p>
<p>It is a comprehensive treatment for both hypertrophic (raised) and atrophic (depressed) acne scars </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with acne scars</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with allergies </li><li>Patients allergic to nickel </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 5 days </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<p><strong>WITH CO2 LASER </strong></p>
<p>The fractional CO2 laser is a light-based system that interacts with the skin, removing its most superficial layers to renew the epidermis and regenerating the deeper layers to tighten it, which softens the scar; it can be used on any scar previously evaluated by the doctor </p>
<p>In addition, the CO2 laser helps improve fine wrinkles, pores, superficial dark spots and solar lentigines (sun spots) </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with scarring (scars must be evaluated by the doctor) </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Skin tightness </li></ul>
<ul><li>Redness </li></ul>
<ul><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<p><strong>WITH ENDYMED </strong></p>
<p>Endymed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deeper layers of the skin. The new skin generated through collagen production gradually replaces the affected skin; it can be used on any scar previously evaluated by the doctor </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with acne scars </li><li>Patients with scars from injuries </li></ul>
<ul><li>Patients with surgical scars</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Avoid tanning for at least 4 weeks before the session </li><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<p><strong>DURATION: </strong>60 minutes, depending on the area being treated </p>
<p><strong>PAIN: </strong>5/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Herpes in the treatment area</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Minor bruising</li><li>Post-inflammatory hyperpigmentation </li></ul>
<ul><li><strong>WITH PLASMAGE </strong></li></ul>
<p>Plasmage treatment works by creating a series of tiny dots on the skin that trigger an instant contraction and rejuvenation of the skin fibers, remodeling and rejuvenating the treated area and improving the texture, size or depth of the scar; it is also ideal for keloid scars. It is a very safe treatment that works on the epidermis and does not reach the dermal papilla unless the physician deems it necessary.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with acne scars </li><li>Patients with scars from injuries </li></ul>
<ul><li>Patients with surgical scars</li></ul>
<ul><li>Keloids </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Avoid tanning for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the area being treated </p>
<p><strong>PAIN: </strong>3/10, with local anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with heart conditions</li></ul>
<ul><li>Patients with a pacemaker </li></ul>
<ul><li>Metal implants </li></ul>
<ul><li>Pregnancy or breastfeeding </li></ul>
<ul><li>Patients on anticoagulant therapy </li></ul>
<ul><li>Tanned skin</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Keep the lesion covered with Fixomull if and as directed by the doctor </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>Wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not pick off the scab; let it fall off on its own </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Patients with heart conditions</li></ul>
<ul><li>Patients with a pacemaker </li></ul>
<ul><li>Metal implants </li></ul>
<ul><li>Pregnancy or breastfeeding </li></ul>
<ul><li>Patients on anticoagulant therapy </li></ul>', NULL, NULL),
(32, 2, 'tratamiento-antiedad', 'Tratamiento Antiedad', NULL, 'El tratamiento antiedad abarca una variedad de enfoques y productos destinados a reducir los signos del envejecimiento y mejorar la apariencia de la piel.', '2025/01/TRATAMIENTOS-ANTIEDAD-RIONEGRO-683x1024.jpg', '<p>El tratamiento antiedad abarca una variedad de enfoques y productos destinados a reducir los signos del envejecimiento y mejorar la apariencia de la piel.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>pacientes que deseen reducir arrugas</li></ul>
<ul><li>pacientes mejorar la textura de la piel</li></ul>
<ul><li>paciente aumentar la elasticidad y firmeza</li></ul>
<ul><li>mejorar la hidratación de la piel.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Evitar irritantes</li><li>Asistir sin maquillaje </li><li>Evitar el consumo de alcohol </li><li>No tomar medicamentos antiinflamatorios </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Lactancia y embarazo</li></ul>
<ul><li>Infecciones activas </li></ul>
<ul><li>Enfermedades de la piel <strong></p>
<p></strong></li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso del protector solar </li></ul>
<ul><li>No exponerse al sol directamente </li></ul>
<ul><li>No exponerse a fuentes de calor (turcos, saunas, jacuzzi)</p>
<p></li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li></ul>
<ul><li>Inflamación</li></ul>
<ul><li>Tirantez </li></ul>
<ul><li>Irritación</li></ul>', 1, 1, 1, 0, 1, 320, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Anti-Aging Treatment', NULL, 'Anti-aging treatment covers a variety of approaches and products designed to reduce the signs of aging and improve the appearance of the skin.', '<p>Anti-aging treatment covers a variety of approaches and products designed to reduce the signs of aging and improve the appearance of the skin.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who wish to reduce wrinkles</li></ul>
<ul><li>Patients who wish to improve skin texture</li></ul>
<ul><li>Patients who wish to increase skin elasticity and firmness</li></ul>
<ul><li>Improving skin hydration.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Avoid irritants</li><li>Come to your appointment without makeup </li><li>Avoid drinking alcohol </li><li>Do not take anti-inflammatory medications </li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Breastfeeding and pregnancy</li></ul>
<ul><li>Active infections </li></ul>
<ul><li>Skin conditions <strong></p>
<p></strong></li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Use sunscreen </li></ul>
<ul><li>Avoid direct sun exposure </li></ul>
<ul><li>Avoid heat sources (steam rooms, saunas, hot tubs)</p>
<p></li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li></ul>
<ul><li>Inflammation</li></ul>
<ul><li>Tightness </li></ul>
<ul><li>Irritation</li></ul>', NULL, NULL),
(33, 2, 'tratamiento-de-hiperopigmentacion-o-manchas', 'Tratamiento de Hiperpigmentación o Manchas', 'Tratamiento de Hiperpigmentación', 'El tratamiento de hiperpigmentación en medicina estética consiste en reducir o eliminar las manchas oscuras de la piel mediante técnicas como peelings químicos, láser, microneedling y el uso de activos…', '2025/01/TRATAMIENTO-DE-HIPERPIGMENTACION-MANCHAS-RIONEGRO-1024x683.jpg', '<p>El tratamiento de hiperpigmentación en medicina estética consiste en reducir o eliminar las manchas oscuras de la piel mediante técnicas como peelings químicos, láser, microneedling y el uso de activos despigmentantes. Estos procedimientos buscan equilibrar el tono cutáneo, estimular la renovación celular y mejorar la apariencia general de la piel, siempre acompañados de protección solar y seguimiento profesional.</p>', '<p><strong>TERAPIA PARA MACHAS COMPLETO</strong></p>
<p>Tratamiento realizado con diferentes protocolos como Nanopore, Peeling, Spectrum mask con medicamentos indicados para tratar las manchas</p>
<p>Es un tratamiento completo que busca tratar manchas, mejorando la apariencia de la mancha, promoviendo la renovación celular y estimular el colágeno de la piel </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes hiperpigmentación o manchas </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicado en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes alérgicos </li><li>Pacientes alérgicos al níquel </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 5 días </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<p><strong>CON LÁSER IPL </strong></p>
<p>El IPL emite pulsos de luz de alta intensidad que se dirigen selectivamente a las células que contienen el pigmento , como las células responsables de las manchas oscuras sin hacer daño a la piel, mejorando las irregularidades causadas por el pigmento y ayudando a la estimulación de colágeno </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes hiperpigmentación o manchas </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de cremas en la zona el día de la sesión</li><li>Evitar broncearse antes del tratamiento, incluye cámaras de bronceo, al menos 4 semanas antes </li></ul>
<p><strong>DURACIÓN: </strong>20-30 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Sensación de calor en la zona </li><li>En caso de que el paciente se mueva brusco puede causar una quemadura leve </li><li>Hiperpigmentación temporal </li><li>Descamación </li><li>Sensibilidad a la luz solar </li></ul>
<p><strong>CON LÁSER Q-SWITCHED</strong></p>
<p>Es una tecnología avanzada utilizada específicamente para tratar diversas formas de hiperpigmentación y machas de la piel.</p>
<p>El láser Q-switched emite pulsos de luz extremadamente cortos pero muy intensos. Estos pulsos tienen una duración de nanosegundos y son capaces de fragmentar las partículas de pigmento en las capas mas profundas de la piel.</p>
<p>La energía del láser es absorbida selectivamente por las células pigmentadas, esto provoca que el pigmento se rompa en partículas más pequeñas que luego son eliminadas por el sistema linfático. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Lentigos solares</li></ul>
<ul><li>Melasma</li></ul>
<ul><li>Pecas</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de cremas ni maquillaje el día del tratamiento </li></ul>
<ul><li>No haberse bronceado al menos 5 días antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos depende de la lesión </p>
<p><strong>DOLOR: </strong>4/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 5 días </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar el rostro a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Sensación de calor en la zona </li><li>En caso de que el paciente se mueva brusco puede causar una quemadura leve </li><li>Hiperpigmentación temporal </li><li>Descamación </li><li>Sensibilidad a la luz solar </li></ul>
<ul><li><strong>CON LÁSER CO2 </strong></li></ul>
<p>El láser de co2 es un tipo de láser que se utiliza principalmente para el rejuvenecimiento de la piel y tratamiento de diversas condiciones dermatológicas, incluyendo algunas formas de hiperpigmentación y manchas de la piel.</p>
<p>El láser de co2 emite pulsos de luz que vaporiza las capas superficiales de la piel de manera controlada y precisa. Esto estimula la renovación de celular y la producción de colágeno en la piel, el láser de co2 puede penetrar mas profundamente en las capas dérmicas, lo que hace efectivo para tratar manchas y problemas pigmentarios en las capas mas profundas </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes con hiperpigmentación </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<ul><li>informar sobre medicamentos que se están tomando para verificar su fotosensibilidad </li></ul>
<ul><li>no haberse bronceado al menos 5 días antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>piel tirante </li></ul>
<ul><li>enrojecimiento </li></ul>
<ul><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>
<ul><li><strong>CON LÁSER ERBIUM </strong></li></ul>
<p>El láser erbium emite una luz en una longitud de onda especifica que es absorbida por el agua de las capas superficiales de la piel. Esto permite una ablación controlada y precisa de las capaz externas de la piel, el láser erbium elimina las capas superficiales de la piel de manera selectiva, lo que puede incluir células pigmentadas que contribuyen a las manchas faciales y otras irregularidades pigmentaria </p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>pacientes con hiperpigmentación</li></ul>
<ul><li>pacientes con lentigos solares </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<ul><li>informar sobre medicamentos que se están tomando para verificar su fotosensibilidad </li></ul>
<ul><li>no haberse bronceado al menos 5 días antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>3/10 anestesia tópica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes cardiacos </li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia</li><li>Piel bronceada </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante según indicaciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>piel tirante </li></ul>
<ul><li>enrojecimiento </li></ul>
<ul><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación</li></ul>', 1, 1, 1, 0, 1, 330, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Hyperpigmentation or Dark Spot Treatment', 'Hyperpigmentation Treatment', 'Hyperpigmentation treatment in aesthetic medicine aims to reduce or eliminate dark spots on the skin using techniques such as chemical peels, laser, microneedling and the use of active…', '<p>Hyperpigmentation treatment in aesthetic medicine aims to reduce or eliminate dark spots on the skin using techniques such as chemical peels, laser, microneedling and depigmenting active ingredients. These procedures seek to even out skin tone, stimulate cell renewal and improve the overall appearance of the skin, always combined with sun protection and professional follow-up.</p>', '<p><strong>COMPLETE DARK SPOT THERAPY</strong></p>
<p>A treatment that combines different protocols such as Nanopore, Peeling and Spectrum mask with medications indicated for treating dark spots</p>
<p>It is a comprehensive treatment for dark spots that improves their appearance, promotes cell renewal and stimulates the skin''s collagen </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with hyperpigmentation or dark spots </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to your face on the day of the session</li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with allergies </li><li>Patients allergic to nickel </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 5 days </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<p><strong>WITH IPL LASER </strong></p>
<p>IPL emits high-intensity pulses of light that selectively target pigment-containing cells, such as the cells responsible for dark spots, without damaging the skin, improving pigment-related irregularities and helping stimulate collagen </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with hyperpigmentation or dark spots </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li><li>Avoid tanning, including tanning beds, for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>20–30 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>A feeling of warmth in the area </li><li>If the patient moves suddenly, a mild burn may occur </li><li>Temporary hyperpigmentation </li><li>Flaking </li><li>Sensitivity to sunlight </li></ul>
<p><strong>WITH Q-SWITCHED LASER</strong></p>
<p>This is an advanced technology used specifically to treat various forms of hyperpigmentation and dark spots on the skin.</p>
<p>The Q-switched laser emits extremely short but very intense pulses of light. These pulses last nanoseconds and are able to break up pigment particles in the deeper layers of the skin.</p>
<p>The laser energy is selectively absorbed by pigmented cells, causing the pigment to break into smaller particles that are then cleared by the lymphatic system. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Solar lentigines (sun spots)</li></ul>
<ul><li>Melasma</li></ul>
<ul><li>Freckles</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not wear any creams or makeup on the day of treatment </li></ul>
<ul><li>Avoid tanning for at least 5 days before treatment </li></ul>
<p><strong>DURATION: </strong>60 minutes, depending on the lesion </p>
<p><strong>PAIN: </strong>4/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 5 days </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash your face gently and pat it dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>A feeling of warmth in the area </li><li>If the patient moves suddenly, a mild burn may occur </li><li>Temporary hyperpigmentation </li><li>Flaking </li><li>Sensitivity to sunlight </li></ul>
<ul><li><strong>WITH CO2 LASER </strong></li></ul>
<p>The CO2 laser is a type of laser used mainly for skin rejuvenation and to treat various dermatological conditions, including some forms of hyperpigmentation and dark spots.</p>
<p>The CO2 laser emits pulses of light that vaporize the superficial layers of the skin in a controlled and precise way. This stimulates cell renewal and collagen production in the skin; the CO2 laser can penetrate deeper into the dermal layers, which makes it effective for treating dark spots and pigmentation problems in the deeper layers </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with hyperpigmentation </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity </li></ul>
<ul><li>Avoid tanning for at least 5 days before treatment </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Skin tightness </li></ul>
<ul><li>Redness </li></ul>
<ul><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation </li></ul>
<ul><li><strong>WITH ERBIUM LASER </strong></li></ul>
<p>The erbium laser emits light at a specific wavelength that is absorbed by the water in the superficial layers of the skin. This allows a controlled and precise ablation of the outer layers of the skin; the erbium laser selectively removes the superficial layers, which may include pigmented cells that contribute to facial dark spots and other pigment irregularities </p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with hyperpigmentation</li></ul>
<ul><li>Patients with solar lentigines (sun spots) </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity </li></ul>
<ul><li>Avoid tanning for at least 5 days before treatment </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>3/10, with topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with a pacemaker</li><li>Patients with heart conditions </li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area, or with hives (urticaria) </li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding</li><li>Tanned skin </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream as directed by the doctor </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Skin tightness </li></ul>
<ul><li>Redness </li></ul>
<ul><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation</li></ul>', NULL, NULL),
(34, 2, 'tratamiento-de-rojez-facial-o-rosacea', 'Tratamiento de Rojez Facial o Rosácea', NULL, 'El tratamiento de la rojez facial o rosácea se enfoca en reducir el enrojecimiento, los vasos visibles y los brotes inflamatorios mediante tecnologías como láser vascular, luz pulsada intensa (IPL) y cuidados tópicos…', '2025/01/TRATAMIENTO-DE-ROJEZ-ROSACEA-RIONEGRO-683x1024.jpg', '<p>El tratamiento de la rojez facial o rosácea se enfoca en reducir el enrojecimiento, los vasos visibles y los brotes inflamatorios mediante tecnologías como láser vascular, luz pulsada intensa (IPL) y cuidados tópicos especializados.</p>', '<p><strong>CON ENDYMED</strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada ayudando a reducir el los vasos dilatados que generan la rojez en el rostro </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes presentan rojes fácilmente en rostro </li></ul>
<ul><li>Pacientes con diagnóstico de rosácea </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Herpes en el área a tratar</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>hiperpigmentación post inflamatoria </li></ul>
<p><strong>CON LÁSER IPL </strong></p>
<p>La tecnología IPL es utilizada para tratar gran variedad de condiciones de la piel, entre ellas la rosácea, la luz pulsada intensa penetra la superficie de la piel y trata el problema de la raíz, penetra la dermis, una capa mas profunda, sin afectar o lesionar la capa visible de la piel que es la dermis. Destruye el exceso de pigmentación en partículas pequeñas que pueden ser naturalmente eliminadas por el drenaje linfático </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes presentan rojes fácilmente en rostro </li></ul>
<ul><li>Pacientes con diagnóstico de rosácea </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>20 minutos </p>
<p><strong>DOLOR: </strong>4/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Herpes en el área a tratar</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>dolor</li><li>Picazón</li><li>hiperpigmentación</li></ul>', 1, 1, 1, 0, 1, 340, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Facial Redness or Rosacea Treatment', NULL, 'Treatment for facial redness or rosacea focuses on reducing redness, visible blood vessels and inflammatory flare-ups using technologies such as vascular laser, intense pulsed light (IPL) and specialized topical…', '<p>Treatment for facial redness or rosacea focuses on reducing redness, visible blood vessels and inflammatory flare-ups using technologies such as vascular laser, intense pulsed light (IPL) and specialized topical care.</p>', '<p><strong>WITH ENDYMED</strong></p>
<p>Endymed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deeper layers of the skin. The new skin generated through collagen production gradually replaces the affected skin, helping reduce the dilated blood vessels that cause facial redness </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients whose face becomes red easily </li></ul>
<ul><li>Patients diagnosed with rosacea </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Avoid tanning for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>5/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Herpes in the treatment area</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Minor bruising</li><li>Post-inflammatory hyperpigmentation </li></ul>
<p><strong>WITH IPL LASER </strong></p>
<p>IPL technology is used to treat a wide variety of skin conditions, including rosacea. Intense pulsed light penetrates the surface of the skin and treats the problem at its root, reaching the dermis, a deeper layer, without affecting or injuring the visible layer of the skin, the epidermis. It breaks up excess pigmentation into small particles that can be naturally cleared by lymphatic drainage </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients whose face becomes red easily </li></ul>
<ul><li>Patients diagnosed with rosacea </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any cream to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medications you are taking so we can check for photosensitivity</li></ul>
<ul><li>Avoid tanning for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>20 minutes </p>
<p><strong>PAIN: </strong>4/10, with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemaker</li><li>Metal implants</li><li>Jewelry</li><li>Herpes in the treatment area</li><li>Cancer</li><li>Skin conditions or wounds</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, to protect yourself from the sun </li></ul>
<ul><li>No swimming pools, steam rooms, saunas or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use moisturizer only if the doctor recommends it </li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>If flaking occurs, wash gently and pat dry; do not rub</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>No makeup for 10 days </li></ul>
<ul><li>Use a healing cream </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Pain</li><li>Itching</li><li>Hyperpigmentation</li></ul>', NULL, NULL),
(35, 3, 'tratamiento-preventivo-capilar', 'Tratamiento Preventivo Capilar', NULL, 'Un tratamiento preventivo capilar se centra en mantener la salud del cuero cabelludo y del cabello para prevenir problemas futuros como la caída del cabello, la debilitación o la perdida de volumen. Se puede realizar…', '2025/01/TRATAMIENTOS-CAPILARES-RIONEGRO-1024x683.jpg', '<p>Un tratamiento preventivo capilar se centra en mantener la salud del cuero cabelludo y del cabello para prevenir problemas futuros como la caída del cabello, la debilitación o la perdida de volumen.</p>
<p>Se puede realizar con formula médica, nanopore capilar</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con pérdida de cabello </li><li>Pacientes con cabello débil </li><li>Pacientes con pérdida de volumen</li></ul>', 1, 1, 1, 0, 1, 350, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Preventive Hair Treatment', NULL, 'A preventive hair treatment focuses on maintaining the health of the scalp and hair to prevent future problems such as hair loss, weakening, or loss of volume. It can be performed…', '<p>A preventive hair treatment focuses on maintaining the health of the scalp and hair to prevent future problems such as hair loss, weakening, or loss of volume.</p>
<p>It can be performed with a medical prescription or with scalp Nanopore</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with hair loss </li><li>Patients with weak hair </li><li>Patients with loss of volume</li></ul>', NULL, NULL),
(36, 3, 'tratamiento-para-la-caida-del-pelo', 'Tratamiento para la Caída del Cabello', NULL, 'El tratamiento para la caída del pelo se basa en estimular el crecimiento capilar, fortalecer los folículos pilosos y frenar la alopecia mediante técnicas no invasivas y personalizadas según la causa del problema.', '2025/01/TRATAMIENTOS-PARA-CAIDA-DEL-CABELLO-RIONEGRO-683x1024.jpg', '<p>El tratamiento para la caída del pelo se basa en estimular el crecimiento capilar, fortalecer los folículos pilosos y frenar la alopecia mediante técnicas no invasivas y personalizadas según la causa del problema.</p>', '<p><strong>CON NANOPORE</strong></p>
<p>Nanopore Stylus de Sesderma es un protocolo con micro-agujas para tratar el área facial, cuello, escote y cuero cabelludo.</p>
<p>Con Nanopore se estimula la producción de colágeno y elastina, la regeneración de nuevo cabello, provocando la disminución de su caída y mejorando su calidad. Los resultados son diferentes en cada paciente.</p>
<p>Este procedimiento es realizado con un dispositivo que nos permite máxima precisión en el área tratada gracias a las micro-agujas, abriendo al menos 1,500 micro-canales por cm cuadrado que ayudan a que los cocteles que preparamos según las necesidades de cada paciente penetren a la dermis de forma efectiva, segura y sin dolor</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que deseen mejorar la calidad del cabello</li><li>Pacientes que deseen activar la producción de colágeno</li><li>Pacientes que deseen activar la producción de elastina</li><li>Pacientes con alopecia</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado tratamientos en el momento de la sesión </li></ul>
<p><strong>DURACIÓN: </strong>45 a 60 minutos</p>
<p><strong>DOLOR: </strong>3/10 anestesia topica </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes alérgicos </li><li>Pacientes alérgicos al níquel </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>Uso de gorras, sombrero o sombrilla para proteger del sol </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por tratamientos días </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no broncearse </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón</li><li>Hinchazón</li><li>Descamación </li><li>Irritación </li></ul>', 1, 1, 1, 0, 1, 360, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Hair Loss Treatment', NULL, 'Hair loss treatment is based on stimulating hair growth, strengthening hair follicles, and slowing alopecia through non-invasive techniques tailored to the cause of the problem.', '<p>Hair loss treatment is based on stimulating hair growth, strengthening hair follicles, and slowing alopecia through non-invasive techniques tailored to the cause of the problem.</p>', '<p><strong>WITH NANOPORE</strong></p>
<p>Nanopore Stylus by Sesderma is a microneedling protocol for treating the face, neck, décolletage, and scalp.</p>
<p>Nanopore stimulates the production of collagen and elastin and the regeneration of new hair, reducing hair loss and improving hair quality. Results vary from patient to patient.</p>
<p>This procedure is performed with a device that gives us maximum precision in the treated area thanks to its microneedles, which open at least 1,500 microchannels per square centimeter. These help the cocktails we prepare according to each patient''s needs penetrate the dermis effectively, safely, and painlessly</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to improve hair quality</li><li>Patients who want to activate collagen production</li><li>Patients who want to activate elastin production</li><li>Patients with alopecia</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any treatments applied at the time of the session </li></ul>
<p><strong>DURATION: </strong>45 to 60 minutes</p>
<p><strong>PAIN: </strong>3/10, topical anesthesia </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with allergies </li><li>Patients allergic to nickel </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Wear a cap or hat, or use an umbrella, for sun protection </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for the days following treatment </li></ul>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not tan </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Peeling </li><li>Irritation </li></ul>', NULL, NULL),
(37, 4, 'tratamiento-para-celulitis', 'Tratamiento para Celulitis', NULL, 'El tratamiento para la celulitis consiste en reducir la apariencia de la “piel de naranja” mediante técnicas que mejoran la circulación, estimulan el colágeno y eliminan acumulaciones de grasa localizada.', '2025/01/TRATAMIENTO-PARA-CELULITIS-RIONEGRO-683x1024.jpg', '<p>El tratamiento para la celulitis consiste en reducir la apariencia de la “piel de naranja” mediante técnicas que mejoran la circulación, estimulan el colágeno y eliminan acumulaciones de grasa localizada.</p>', '<p><strong>TERAPIA CELULITIS (VACUMTERAPIA, PRESOTERAPIA Y OZONOTERAPIA) </strong></p>
<p>Es un tratamiento que combina 3 tecnologías </p>
<p>La vacumterapia que es un tratamiento no invasivo para combatir la celulitis de primer nivel drenando el tejido adiposo movilizando la grasa hacia el sistema linfático. </p>
<p>Ozonoterapia consiste en la aplicación de micro-inyecciones subcutáneas a nivel de profundidad suficiente como para alcanzar la hipodermis. El problema principal de la celulitis es la inflamación del tejido que circunda a las células grasas, donde se forma un edema y se quiebra la circulación. Allí no hay manera de metabolizar el tejido adiposo que se encuentra mezclado con líquido y toxinas, formando los típicos nódulos. En ese sentido, la ozonoterapia podría llegar a reducir el depósito de grasa, y en cierta manera activar la circulación para que no vuelva a formarse nuevamente.</p>
<p>La presoterapia que se trata de un tratamiento estético que utiliza aire a presión para hacer un drenaje linfático y mejorando la circulación.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Pacientes con celulitis en pierna posterior y glúteos</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>45 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón leve</li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON CONTOUR SHAPE</strong></p>
<p>El Contour Shape es un equipo muy completo que usa 4 tecnologías diferentes, Radiofrecuencia Bipolar, Infrarrojo, Endermología y vacumterapia, éstas diferentes tecnologías trabajan en conjunto para lograr la reducción del espesor de la célula grasa consiguiendo una y mejoramiento de la celulitis. </p>
<p>Es un tratamiento no invasivo que nos ayuda a mejorar visible de la apariencia de piel de naranja. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con celulitis en pierna posterior y glúteos</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>10 minutos por zona </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON CRISTAL ICE LIPO </strong></p>
<p>Es un tratamiento dermatológico no invasivo, cuyo objetivo es destruir las células grasas (adiposos) bajando su temperatura para que se descompongan y sean eliminadas, sin dañar el resto de las células de la piel. Las temperaturas utilizadas son por debajo de los ceros grados. sin cirugías ni incapacidades, esta técnica puede reducir la celulitis y los depósitos de grasa.</p>
<p>Las células grasas son extremadamente intolerantes al frío. Los adipocitos que se exponen a temperaturas bajo cero, sufren apoptosis celular y se autodestruyen. El contenido de las células grasas se elimina a través del sistema linfático. Al eliminar los depósitos de grasa y la grasa subyacente, la celulitis disminuye.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Pacientes con celulitis en pierna posterior y glúteos</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN:</strong> 90 min por zona</p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CUIDADOS POSTERIORES: </strong></p>
<ul><li>Mantener buena hidratación (8 a 10 vasos de agua al día)</li><li>Tener un estilo de vida saludable, incluyendo una dieta balanceada y nutricional</li><li>Masajear el área tratada dos o tres veces al día con el método de “palpate-roll” durante la primera semana después del tratamiento</li><li>Hacer ejercicio diariamente (mínimo 30 minutos de caminata diarios)</li><li>Evitar el consumo del alcohol y cae durante el proceso de drenaje linfático. También se recomienda combinar otros tipos de tratamiento, como drenaje linfático, masaje de drenaje </li></ul>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o en proceso de lactancia</li><li>No es recomendable en menores de edad </li><li>Personas con enfermedades cardiovasculares </li><li>Personas con enfermedad de Raynaud</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Dolor del teiido muscular </li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>Sensación de entumecimiento en las áreas tratadas</li><li>Quemadura o congelamiento</li><li>Hiperpigmentación o manchas </li><li>Plurito</li></ul>
<p><strong>CON ENZIMAS</strong></p>
<p>Las enzimas son un grupo de sustancias naturales metabólicas que están presentes de manera normal en el cuerpo. Ayudan a nuestro organismo a mantener y controlar las funciones de nuestro cuerpo.</p>
<p>Las enzimas recombinantes se obtienen de un proceso biocompatible y natural, que permite concentrar al máximo los principios activos de 3 enzimas: colagenasa, hialuronidasa y lipasa; las que en conjunto ayudan a disminuir la celulitis.</p>
<p>Con las enzimas se logra penetrar el tejido subcutáneo, llegando de mejor manera hasta los nódulos de grasa y células adiposas, por lo que eliminar la celulitis y las células de grasa, es más factible que con otros tratamientos. La cantidad de sesiones las determinará la doctora y pueden ser combinadas con Radiofrecuencia dependiendo de la evaluación entregada por el especialista.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que quieren mejorar la celulitis</li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en la zona a tratar el día de la sesión </li><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>no estar tomando anticoagulantes</li></ul>
<ul><li>embarazo o lactancia</li></ul>
<ul><li>infección cutánea activa</li></ul>
<ul><li>alergias</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>tomar abundante agua </li></ul>
<ul><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li><li>Realizar los masajes post indicados por el médico tratante </li><li>No realizar ejercicio por 24 horas</li><li>Mantener actividad física después de las 24 horas pots al tratamiento </li><li>Llevar una dieta baja en carbohidratos </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Pequeñas equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción</li><li>Enrojecimiento </li></ul>
<ul><li>Picazón</li></ul>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez, fibrosis, celulitis entre otros.<br>Al ser la más potente y óptima, tiene excelentes resultados en tratamientos para la celulitis, alcanzando un incremento de temperatura hasta los 45 °C, que permite deshidratar los adipocitos y mejorar la calidad de la piel, mediante la expansión de las arterias y vasos sanguíneos, lo que genera una mayor irrigación sanguínea, flujo de oxígeno y nutrientes a la piel.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con celulistis</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras</li></ul>', 1, 0, 1, 0, 1, 370, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Cellulite Treatment', NULL, 'Cellulite treatment aims to reduce the appearance of “orange peel” skin through techniques that improve circulation, stimulate collagen, and eliminate localized fat deposits.', '<p>Cellulite treatment aims to reduce the appearance of “orange peel” skin through techniques that improve circulation, stimulate collagen, and eliminate localized fat deposits.</p>', '<p><strong>CELLULITE THERAPY (VACUUM THERAPY, PRESSOTHERAPY, AND OZONE THERAPY) </strong></p>
<p>This treatment combines 3 technologies </p>
<p>Vacuum therapy is a non-invasive treatment for first-degree cellulite that drains adipose tissue by mobilizing fat toward the lymphatic system. </p>
<p>Ozone therapy consists of applying subcutaneous micro-injections deep enough to reach the hypodermis. The main problem in cellulite is inflammation of the tissue surrounding the fat cells, where edema forms and circulation breaks down. There, the body has no way to metabolize the adipose tissue, which is mixed with fluid and toxins, forming the typical nodules. In this sense, ozone therapy may help reduce fat deposits and, to some extent, activate circulation so that they do not form again.</p>
<p>Pressotherapy is an aesthetic treatment that uses pressurized air to perform lymphatic drainage and improve circulation.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with cellulite on the back of the legs and buttocks</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>45 minutes </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Mild itching</li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH CONTOUR SHAPE</strong></p>
<p>Contour Shape is a very comprehensive device that uses 4 different technologies: bipolar radiofrequency, infrared, endermology, and vacuum therapy. These technologies work together to reduce the thickness of fat cells, resulting in an improvement in cellulite. </p>
<p>It is a non-invasive treatment that helps visibly improve the orange-peel appearance of the skin. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with cellulite on the back of the legs and buttocks</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>10 minutes per area </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH CRISTAL ICE LIPO </strong></p>
<p>This is a non-invasive dermatological treatment designed to destroy fat cells (adipocytes) by lowering their temperature so that they break down and are eliminated, without damaging the rest of the skin cells. The temperatures used are below zero degrees. With no surgery and no downtime, this technique can reduce cellulite and fat deposits.</p>
<p>Fat cells are extremely intolerant of cold. Adipocytes exposed to sub-zero temperatures undergo cellular apoptosis and self-destruct. The contents of the fat cells are eliminated through the lymphatic system. As fat deposits and the underlying fat are eliminated, cellulite decreases.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients with cellulite on the back of the legs and buttocks</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION:</strong> 90 min per area</p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>AFTERCARE: </strong></p>
<ul><li>Stay well hydrated (8 to 10 glasses of water a day)</li><li>Maintain a healthy lifestyle, including a balanced, nutritious diet</li><li>Massage the treated area two or three times a day using the “palpate-roll” method during the first week after treatment</li><li>Exercise daily (at least 30 minutes of walking a day)</li><li>Avoid alcohol and coffee during the lymphatic drainage process. Combining other types of treatment, such as lymphatic drainage or drainage massage, is also recommended </li></ul>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding</li><li>Not recommended for minors </li><li>People with cardiovascular disease </li><li>People with Raynaud''s disease</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Muscle tissue pain </li><li>Itching</li><li>Swelling</li><li>Small bruises</li><li>Numbness in the treated areas</li><li>Burns or frostbite</li><li>Hyperpigmentation or dark spots </li><li>Pruritus</li></ul>
<p><strong>WITH ENZYMES</strong></p>
<p>Enzymes are a group of natural metabolic substances that are normally present in the body. They help our body maintain and regulate its functions.</p>
<p>Recombinant enzymes are obtained through a biocompatible, natural process that maximizes the concentration of the active ingredients of 3 enzymes: collagenase, hyaluronidase, and lipase, which together help reduce cellulite.</p>
<p>Enzymes are able to penetrate the subcutaneous tissue, reaching fat nodules and adipose cells more effectively, which makes eliminating cellulite and fat cells more feasible than with other treatments. The number of sessions will be determined by the doctor, and they may be combined with radiofrequency depending on the specialist''s assessment.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to improve cellulite</li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any creams applied to the treatment area on the day of the session </li><li>Do not tan for at least 4 weeks before treatment </li></ul>
<ul><li>Let us know about any medication you are taking so we can check for photosensitivity</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Taking anticoagulants</li></ul>
<ul><li>Pregnancy or breastfeeding</li></ul>
<ul><li>Active skin infection</li></ul>
<ul><li>Allergies</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Drink plenty of water </li></ul>
<ul><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li><li>Do the post-treatment massages indicated by your treating physician </li><li>Do not exercise for 24 hours</li><li>Stay physically active once 24 hours have passed after treatment </li><li>Follow a low-carbohydrate diet </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Small bruises</li><li>Edema (swelling)</li><li>Pain at the injection site</li><li>Redness </li></ul>
<ul><li>Itching</li></ul>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the altered cellular mechanisms responsible for various aesthetic concerns such as skin laxity, fibrosis, and cellulite, among others.<br>Because it is the most powerful and optimal option, it achieves excellent results in cellulite treatment, raising the temperature up to 45 °C, which dehydrates adipocytes and improves skin quality by dilating arteries and blood vessels, generating greater blood flow and delivery of oxygen and nutrients to the skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with cellulite</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the area to be treated </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or expose it to cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs, or linear marks in the area, see your doctor and let them know.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs</li></ul>', NULL, NULL),
(38, 4, 'tratamientos-para-flacidez', 'Tratamientos para Flacidez', NULL, 'En medicina estética, los tratamientos para la flacidez buscan recuperar la firmeza y elasticidad de la piel mediante técnicas no invasivas que estimulan el colágeno, mejoran la textura y redefinen los contornos…', '2025/01/TRATAMIENTOS-PARA-FLACIDEZ-RIONEGRO-683x1024.jpg', '<p>En medicina estética, los tratamientos para la flacidez buscan recuperar la firmeza y elasticidad de la piel mediante técnicas no invasivas que estimulan el colágeno, mejoran la textura y redefinen los contornos corporales y faciales.</p>', '<p><strong>CON ENDYMED</strong></p>
<p>Endymed intensif RF usa microagujas para entregar la energía de la radiofrecuencia selectivamente en las capas mas profundas de la piel. La nueva piel generada a partir de la producción de colágeno reemplaza progresivamente a la piel afectada ayudando a lograr la retracción y el tensado de la piel, mejorar su calidad y grosor y disminuir la flacidez”.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Para pacientes tengan flacidez a causa de los embarazos, la edad o cualquier otra causa.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li></ul>
<ul><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li></ul>
<ul><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>60 min </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Marcapasos</li><li>Implantes metálicos</li><li>Joyas</li><li>Cáncer</li><li>Patologías cutáneas o heridas</li><li>Cirugías o peeling reciente</li><li>Tratamientos con isotretinoina o retinoicos.</li><li>Historial previo de queloide</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li></ul>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>Suspender cremas por 10 días, excepto el protector solar </li></ul>
<ul><li>Uso de hidratante solo si la doctora lo indica </li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>en caso de descamación lavar y secar a toques no bruscamente</li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona ni depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li></ul>
<ul><li>no broncearse </li></ul>
<ul><li>uso de cicatrizante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento</li><li>Pequeñas costras </li><li>dolor</li><li>Picazón</li><li>Hinchazón</li><li>hiperpigmentación post inflamatoria </li></ul>
<p><strong>CON CONTOUR SHAPE</strong></p>
<p>El Contour Shape es un equipo muy completo que usa 4 tecnologías diferentes, Radiofrecuencia Bipolar, Infrarrojo, Endermología y vacumterapia, éstas diferentes tecnologías trabajan en conjunto para lograr la reducción del espesor de la célula grasa consiguiendo una notable mejoría en la flacidez tanto fácil como corporal.</p>
<p>¡¡La formación de colágeno logra mejorar la flacidez corporal y facial!</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>20 minutos por zona </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez, fibrosis, celulitis entre otros.</p>
<p>Activa el colágeno y elastina de la zona tratada para obtener piel firme y tensa.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras</li></ul>', 1, 0, 1, 0, 1, 380, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Skin Laxity Treatments', NULL, 'In aesthetic medicine, skin laxity treatments aim to restore the skin''s firmness and elasticity through non-invasive techniques that stimulate collagen, improve texture, and redefine contours…', '<p>In aesthetic medicine, skin laxity treatments aim to restore the skin''s firmness and elasticity through non-invasive techniques that stimulate collagen, improve texture, and redefine body and facial contours.</p>', '<p><strong>WITH ENDYMED</strong></p>
<p>Endymed Intensif RF uses microneedles to deliver radiofrequency energy selectively into the deepest layers of the skin. The new skin generated through collagen production progressively replaces the affected skin, helping to achieve skin retraction and tightening, improve its quality and thickness, and reduce laxity.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>For patients with skin laxity caused by pregnancy, aging, or any other cause.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any cream applied to the treatment area on the day of the session</li></ul>
<ul><li>Let us know about any medication you are taking so we can check for photosensitivity</li></ul>
<ul><li>Do not tan for at least 4 weeks before treatment </li></ul>
<p><strong>DURATION: </strong>60 min </p>
<p><strong>PAIN: </strong>5/10, topical anesthesia</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pacemakers</li><li>Metal implants</li><li>Jewelry</li><li>Cancer</li><li>Skin conditions or wounds</li><li>Recent surgery or peel</li><li>Treatment with isotretinoin or retinoids.</li><li>History of keloids</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li></ul>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Stop using creams for 10 days, except sunscreen </li></ul>
<ul><li>Use a moisturizer only if the doctor indicates it </li></ul>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>If peeling occurs, wash and pat dry gently, without rubbing</li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not tan </li></ul>
<ul><li>Use a healing ointment </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness</li><li>Small scabs </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Post-inflammatory hyperpigmentation </li></ul>
<p><strong>WITH CONTOUR SHAPE</strong></p>
<p>Contour Shape is a very comprehensive device that uses 4 different technologies: bipolar radiofrequency, infrared, endermology, and vacuum therapy. These technologies work together to reduce the thickness of fat cells, achieving a noticeable improvement in both facial and body skin laxity.</p>
<p>Collagen formation helps improve body and facial skin laxity!</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with skin laxity </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>20 minutes per area </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the altered cellular mechanisms responsible for various aesthetic concerns such as skin laxity, fibrosis, and cellulite, among others.</p>
<p>It activates collagen and elastin in the treated area for firm, tight skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the area to be treated </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or expose it to cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs, or linear marks in the area, see your doctor and let them know.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs</li></ul>', NULL, NULL),
(39, 4, 'tratamientos-de-reduccion-y-moldeamiento-corporal', 'Reducción y Moldeamiento Corporal', 'Tratamiento de Reducción y Moldeamiento Corporal', 'En medicina estética, los tratamientos de reducción y moldeamiento corporal están diseñados para eliminar grasa localizada, mejorar la silueta y tonificar la piel sin necesidad de cirugía, ofreciendo resultados…', '2025/01/TRATAMIENTOS-PARA-REDUCCION-Y-MOLDEAMIENTO-CORPORAL-RIONEGRO-2-1024x683.jpg', '<p>En medicina estética, los tratamientos de reducción y moldeamiento corporal están diseñados para eliminar grasa localizada, mejorar la silueta y tonificar la piel sin necesidad de cirugía, ofreciendo resultados visibles y progresivos.</p>', '<p><strong>CON CRISTAL ICE LIPO </strong></p>
<p>Es un tratamiento dermatológico no invasivo, cuyo objetivo es destruir las células grasas (adiposos) bajando su temperatura para que se descompongan y sean eliminadas, sin dañar el resto de las células de la piel. Las temperaturas utilizadas son por debajo de los ceros grados. sin cirugías ni incapacidades.</p>
<p>Puede aplicarse en abdomen, espalda, brazos, piernas, papada.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con exceso de grasa localizada </li></ul>
<p><strong>CUIDADOS PREVIOS: </strong></p>
<ul><li>No tener aplicados ningún tipo de cremas en la zona a tratar el día de la sesión</li><li>Asistir con topa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>60 minutos </p>
<p><strong>DOLOR: </strong>6/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o en proceso de lactancia</li><li>No es recomendable en menores de edad </li><li>Personas con enfermedades cardiovasculares </li><li>Personas con enfermedad de Raynaud</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener buena hidratación (8 a 10 vasos de agua al día)</li><li>Tener un estilo de vida saludable, incluyendo una dieta balanceada y nutricional</li><li>Masajear el área tratada dos o tres veces al día con el método de “palpate-roll” durante la primera semana después del tratamiento</li><li>Hacer ejercicio diariamente (mínimo 30 minutos de caminata diarios)</li><li>Evitar el consumo del alcohol y cae durante el proceso de drenaje linfático. También se recomienda combinar otros tipos de tratamiento, como drenaje linfático, masaje de drenaje </li><li>Realizar los masajes post indicados por la médico tratante </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Dolor del teiido muscular </li><li>Picazón</li><li>Hinchazón</li><li>pequeños moretones</li><li>sensación de entumecimiento en las áreas tratadas</li><li>Quemadura o congelamiento</li><li>Hiperpigmentación o manchas </li></ul>
<p><strong>CON CONTOUR SHAPE</strong></p>
<p>El Contour Shape es un equipo muy completo que usa 4 tecnologías diferentes, Radiofrecuencia Bipolar, Infrarrojo, Endermología y vacumterapia, éstas diferentes tecnologías trabajan en conjunto para lograr la reducción del espesor de la célula grasa consiguiendo una notable reducción de medidas.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desea moldear su cuerpo </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>10 minutos por zona </p>
<p><strong>DOLOR: </strong>4/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON ENZIMAS </strong></p>
<p>Las enzimas recombinantes son una serie de enzimas (específicamente tres: hialuronidasa, colagenasa y lipasa) que actúan en los tejidos para mejorar las zonas que requieran de reafirmación, eliminación de fibrosis e incluso eliminación de pequeñas cantidades de grasa, dando resultados geniales a partir de la primera sesión que son permanentes.</p>
<p>tratamiento para grasa localizada o Lipo enzimática (abdomen, papada, piernas, brazos.)</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desea moldear su cuerpo </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>No realizarlo en estado de embarazo o lactancia.</li><li>No realizarlo si hay historial de alergias al ácido hialurónico o alguna de las enzimas.</li><li>No realizar si se encuentra en tratamiento oncológico (activo en los últimos 6 meses).</li><li>No realizarlo si se encuentra en tratamiento con antibióticos, antihistamínicos, corticoesteroides, betabloqueadores, retinoides, ácido azelaico, terapias anti acné o cuyo tratamiento haya finalizado en 2 semanas anteriores.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener una dieta balanceada.</li><li>Beber abundante agua.</li><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li><li>No realizar otros tratamientos en la zona posterior al tratamiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Eritema (rojez)</li><li>Prurito (picazón) </li><li>Equimosis (morados)</li><li>Edema (Inflamación)</li><li>Dolor en la zona de punción.</li><li>Malestar general, que se reducen con el uso de analgésicos antiinflamatorios no esteroides (AINEs).</li></ul>
<p><strong>CON CONTOURPRO </strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares.</p>
<p>Con nuestra tecnología, puedes obtener una reducción del contorno corporal, levantamiento de zonas caídas, aumento de la producción de colágeno y elastina, ayudando a que la piel sea más firme y con más brillo.</p>
<p>Adicional a esto es un excelente equipo para post- operatorios con excelentes resultados.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con flacidez</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras o ampollas</li></ul>', 1, 0, 1, 1, 1, 390, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Body Reduction and Contouring', 'Body Reduction and Contouring Treatment', 'In aesthetic medicine, body reduction and contouring treatments are designed to eliminate localized fat, improve your silhouette, and tone the skin without surgery, delivering results…', '<p>In aesthetic medicine, body reduction and contouring treatments are designed to eliminate localized fat, improve your silhouette, and tone the skin without surgery, delivering visible, progressive results.</p>', '<p><strong>WITH CRISTAL ICE LIPO </strong></p>
<p>This is a non-invasive dermatological treatment designed to destroy fat cells (adipocytes) by lowering their temperature so that they break down and are eliminated, without damaging the rest of the skin cells. The temperatures used are below zero degrees. No surgery and no downtime.</p>
<p>It can be applied to the abdomen, back, arms, legs, and double chin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with excess localized fat </li></ul>
<p><strong>BEFORE YOUR TREATMENT: </strong></p>
<ul><li>Do not have any creams applied to the treatment area on the day of the session</li><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>60 minutes </p>
<p><strong>PAIN: </strong>6/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding</li><li>Not recommended for minors </li><li>People with cardiovascular disease </li><li>People with Raynaud''s disease</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Stay well hydrated (8 to 10 glasses of water a day)</li><li>Maintain a healthy lifestyle, including a balanced, nutritious diet</li><li>Massage the treated area two or three times a day using the “palpate-roll” method during the first week after treatment</li><li>Exercise daily (at least 30 minutes of walking a day)</li><li>Avoid alcohol and coffee during the lymphatic drainage process. Combining other types of treatment, such as lymphatic drainage or drainage massage, is also recommended </li><li>Do the post-treatment massages indicated by your treating physician </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Muscle tissue pain </li><li>Itching</li><li>Swelling</li><li>Small bruises</li><li>Numbness in the treated areas</li><li>Burns or frostbite</li><li>Hyperpigmentation or dark spots </li></ul>
<p><strong>WITH CONTOUR SHAPE</strong></p>
<p>Contour Shape is a very comprehensive device that uses 4 different technologies: bipolar radiofrequency, infrared, endermology, and vacuum therapy. These technologies work together to reduce the thickness of fat cells, achieving a noticeable reduction in body measurements.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to contour their body </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>10 minutes per area </p>
<p><strong>PAIN: </strong>4/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not use any creams not recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH ENZYMES </strong></p>
<p>Recombinant enzymes are a group of enzymes (specifically three: hyaluronidase, collagenase, and lipase) that act on the tissues to improve areas that need firming, eliminate fibrosis, and even eliminate small amounts of fat, delivering great results from the first session that are permanent.</p>
<p>Treatment for localized fat, or enzymatic lipo (abdomen, double chin, legs, arms).</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to contour their body </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Do not undergo this treatment if you are pregnant or breastfeeding.</li><li>Do not undergo this treatment if you have a history of allergy to hyaluronic acid or to any of the enzymes.</li><li>Do not undergo this treatment if you are receiving cancer treatment (active within the last 6 months).</li><li>Do not undergo this treatment if you are being treated with antibiotics, antihistamines, corticosteroids, beta-blockers, retinoids, azelaic acid, or anti-acne therapies, or if any such treatment ended within the previous 2 weeks.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Maintain a balanced diet.</li><li>Drink plenty of water.</li><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li><li>Do not undergo other treatments in the area after this treatment.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>General discomfort, which is relieved with nonsteroidal anti-inflammatory drugs (NSAIDs).</li></ul>
<p><strong>WITH CONTOURPRO </strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates cellular mechanisms.</p>
<p>With our technology, you can achieve a reduction in body contour, lifting of sagging areas, and increased collagen and elastin production, helping your skin become firmer and more radiant.</p>
<p>In addition, it is an excellent device for post-operative care, with excellent results.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with skin laxity</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the area to be treated </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or expose it to cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs, or linear marks in the area, see your doctor and let them know.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs or blisters</li></ul>', NULL, NULL),
(40, 4, 'tratamientos-para-fibrosis', 'Tratamientos para Fibrosis', NULL, 'En medicina estética, los tratamientos para la fibrosis buscan suavizar las zonas endurecidas de la piel, mejorar la textura y reducir molestias causadas por acumulaciones de tejido cicatricial, especialmente después…', '2025/01/TRATAMIENTOS-PARA-FIBROSIS-RIONEGRO-1024x683.jpg', '<p>En medicina estética, los tratamientos para la fibrosis buscan suavizar las zonas endurecidas de la piel, mejorar la textura y reducir molestias causadas por acumulaciones de tejido cicatricial, especialmente después de cirugías como liposucción o abdominoplastia.</p>', '<p><strong>CON ENZIMAS</strong></p>
<p>Las enzimas recombinantes son una serie de enzimas (específicamente tres: hialuronidasa, colagenasa y lipasa) que actúan en los tejidos para mejorar las zonas que requieran de reafirmación, eliminación de fibrosis e incluso eliminación de pequeñas cantidades de grasa, dando resultados geniales a partir de la primera sesión que son permanentes. se usan para casos de fibrosis posterior a alguna cicatriz por un traumatismo tipo quemadura o alguna fibrosis postoperatoria disminuyéndola e incluso eliminándola</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que presentan fibrosis </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>No realizarlo en estado de embarazo o lactancia.</li><li>No realizarlo si hay historial de alergias al ácido hialurónico o alguna de las enzimas.</li><li>No realizar si se encuentra en tratamiento oncológico (activo en los últimos 6 meses).</li><li>No realizarlo si se encuentra en tratamiento con antibióticos, antihistamínicos, corticoesteroides, betabloqueadores, retinoides, ácido azelaico, terapias anti acné o cuyo tratamiento haya finalizado en 2 semanas anteriores.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener una dieta balanceada.</li><li>Beber abundante agua.</li><li>No aplicar compresas frías o hielo.</li><li>Evitar piscinas y sauna por 1 semana.</li><li>Seguir las instrucciones de su especialista.</li><li>No realizar otros tratamientos en la zona posterior al tratamiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Rojez </li><li>Picazón</li><li>Morados </li><li>Inflamación</li></ul>
<ul><li>Dolor en la zona de punción</li><li>Malestar general</li></ul>
<p><strong>CON CONTOURPRO</strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez, fibrosis, celulitis entre otros.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con fibrosis </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras o ampollas</li></ul>', 1, 0, 1, 0, 1, 400, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Fibrosis Treatments', NULL, 'In aesthetic medicine, fibrosis treatments aim to soften hardened areas of the skin, improve texture, and reduce discomfort caused by buildup of scar tissue, especially after…', '<p>In aesthetic medicine, fibrosis treatments aim to soften hardened areas of the skin, improve texture, and reduce discomfort caused by buildup of scar tissue, especially after surgeries such as liposuction or abdominoplasty.</p>', '<p><strong>WITH ENZYMES</strong></p>
<p>Recombinant enzymes are a group of enzymes (specifically three: hyaluronidase, collagenase, and lipase) that act on the tissues to improve areas that need firming, eliminate fibrosis, and even eliminate small amounts of fat, delivering great results from the first session that are permanent. They are used in cases of fibrosis following a scar from trauma such as a burn, or in postoperative fibrosis, reducing it and even eliminating it</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with fibrosis </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any creams to the area on the day of the session</li></ul>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Do not undergo this treatment if you are pregnant or breastfeeding.</li><li>Do not undergo this treatment if you have a history of allergy to hyaluronic acid or to any of the enzymes.</li><li>Do not undergo this treatment if you are receiving cancer treatment (active within the last 6 months).</li><li>Do not undergo this treatment if you are being treated with antibiotics, antihistamines, corticosteroids, beta-blockers, retinoids, azelaic acid, or anti-acne therapies, or if any such treatment ended within the previous 2 weeks.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Maintain a balanced diet.</li><li>Drink plenty of water.</li><li>Do not apply cold compresses or ice.</li><li>Avoid swimming pools and saunas for 1 week.</li><li>Follow your specialist''s instructions.</li><li>Do not undergo other treatments in the area after this treatment.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Itching</li><li>Bruising </li><li>Swelling</li></ul>
<ul><li>Pain at the injection site</li><li>General discomfort</li></ul>
<p><strong>WITH CONTOURPRO</strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the altered cellular mechanisms responsible for various aesthetic concerns such as skin laxity, fibrosis, and cellulite, among others.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with fibrosis </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the area to be treated </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators, or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or expose it to cold sources, ice packs, or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs, or linear marks in the area, see your doctor and let them know.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs or blisters</li></ul>', NULL, NULL);

INSERT INTO treatments (id, category_id, slug, title, card_title, excerpt, image, intro_html, body_html, for_women, for_men, has_page, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, title_en, card_title_en, excerpt_en, intro_html_en, body_html_en, seo_title_en, meta_description_en) VALUES
(41, 4, 'tratamiento-de-aranitas-corporales', 'Tratamiento de Arañitas Corporales', NULL, 'En medicina estética, el tratamiento de arañitas corporales (telangiectasias) consiste en eliminar o reducir las pequeñas venas visibles en la piel mediante técnicas como escleroterapia o láser vascular, mejorando la…', '2025/10/TRATAMIENTO-PARA-ARANITAS-CORPORALES-1024x683.jpg', '<p>En medicina estética, el tratamiento de arañitas corporales (telangiectasias) consiste en eliminar o reducir las pequeñas venas visibles en la piel mediante técnicas como escleroterapia o láser vascular, mejorando la apariencia y salud de las piernas y otras zonas afectadas.</p>', '<p><strong>CON SPIDER </strong></p>
<p>Se utilizan microagujas descartables, esterilizadas y recubiertas con un material aislante que protege los tejidos circundantes. La sesión dura alrededor de 20 minutos. En ese lugar queda una pequeña cascarita que desaparece en 10 días.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Telangiectasias</li><li>Cuperosis</li><li>rosácea </li><li>puntos rubí.</li><li>arañitas</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>5/10 anestesia topica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Pacientes alérgicos al acero quirúrgico de grado médico utilizado en las agujas.</li><li>Embarazo o lactancia </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>aplicar cicatrizante en la zona trata </li></ul>
<ul><li>no retirar la costra bruscamente dejar que caiga sola</li></ul>
<ul><li>aplicar protector solar </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Leve eritema (rojez)</li><li>Leve edema (Inflamación)</li></ul>
<ul><li>Ardor o picor en la zona </li></ul>
<ul><li>Aparición de costras </li></ul>
<ul><li>Hiperpigmentación por mal cuidado posterior </li></ul>
<p><strong>CON LÁSER </strong></p>
<p>Las telangiectasias faciales son lesiones de la piel del rostro que necesariamente, requieren tratamientos sucesivos, simultáneos y seguros como la fotocoagulación a través del láser o las luces pulsadas, que deben ser aplicados por un dermatólogo experimentado.</p>
<p>El láser de KTP de 532 nm es altamente efectivo para las lesiones vasculares superficiales de escaso diámetro, como las arañas vasculares del rostro. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Telangiectasias</li><li>rosácea </li><li>arañitas</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener ningún tipo de cremas aplicadas en el rostro el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos zona </p>
<p><strong>DOLOR: </strong>5/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li></ul>
<ul><li>No piscinas, turcos, sauna o jacuzzi </li></ul>
<ul><li>aplicar cicatrizante en la zona trata </li></ul>
<ul><li>no retirar la costra bruscamente dejar que caiga sola</li></ul>
<ul><li>aplicar protector solar </li></ul>
<ul><li>no rascarse la zona tratada </li></ul>
<ul><li>no rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li></ul>
<ul><li>no uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Leve eritema (rojez)</li><li>Leve edema (Inflamación)</li><li>Ardor o picor en la zona </li></ul>
<ul><li>Aparición de costras </li></ul>
<ul><li>Hiperpigmentación por mal cuidado posterior </li></ul>
<ul><li><strong>ESCLEROTERIA </strong></li></ul>
<p>Consiste en inyectar una solución en la vena mediante una aguja. La solución de escleroterapia hace que la vena se fibrose. La fibrosis obliga a la sangre a circular por venas sanas. Luego, la vena colapsada desaparece.</p>
<p>Después de la escleroterapia, las venas tratadas tienden a desaparecer en unas pocas semanas, aunque a veces no desaparecen del todo. El resultado final puede tardar un mes o más en verse. Normalmente se requieren más de una sesión de escleroterapia.</p>
<p>La escleroterapia permite tratar las venas retorcidas y dilatadas, que se conocen como várices. Las várices suelen formarse en las piernas. Este tratamiento funciona mejor en várices pequeñas</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con venas varices</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No consumir medicamentos anticoagulantes una semana antes de la sesión </li></ul>
<ul><li>No te afeites las piernas antes de la sesión </li></ul>
<ul><li>no apliques cremas en ellas el día de la sesión </li></ul>
<ul><li>Usa prendas sueltas y cómodas<strong>.</strong></li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>2/10 </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>El embarazo</li><li>antecedentes de hipercoagulación </li><li>alergia a cualquier agente</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>El uso de medias de compresión o vendajes (generalmente durante unas dos semanas) mantendrá la presión sobre las venas tratadas.</li><li>No te afeites la pierna ni apliques cremas hasta que la zona cicatrice.</li><li>Realizar caminara continua</li><li>Evitar la exposición al sol durante 5 días después de la sesión </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Morados </li></ul>
<ul><li>Dolor</li></ul>
<ul><li>Inflamación </li></ul>
<ul><li>Oscurecimiento de la piel </li><li>Reacción alérgica </li></ul>', 1, 1, 1, 0, 1, 410, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Body Spider Vein Treatment', NULL, 'In aesthetic medicine, body spider vein treatment (telangiectasias) consists of eliminating or reducing the small veins visible on the skin through techniques such as sclerotherapy or vascular laser, improving the…', '<p>In aesthetic medicine, body spider vein treatment (telangiectasias) consists of eliminating or reducing the small veins visible on the skin through techniques such as sclerotherapy or vascular laser, improving the appearance and health of the legs and other affected areas.</p>', '<p><strong>WITH SPIDER </strong></p>
<p>Disposable, sterilized microneedles coated with an insulating material that protects the surrounding tissue are used. The session lasts about 20 minutes. A small scab remains at the treated spot and disappears within 10 days.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Telangiectasias</li><li>Couperose</li><li>Rosacea </li><li>Cherry angiomas (ruby spots).</li><li>Spider veins</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to the face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>5/10, topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients with pacemakers</li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Patients allergic to the medical-grade surgical steel used in the needles.</li><li>Pregnancy or breastfeeding </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Apply a healing ointment to the treated area </li></ul>
<ul><li>Do not pick off the scab; let it fall off on its own</li></ul>
<ul><li>Apply sunscreen </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not wear makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li></ul>
<ul><li>Burning or itching in the area </li></ul>
<ul><li>Scab formation </li></ul>
<ul><li>Hyperpigmentation due to improper aftercare </li></ul>
<p><strong>WITH LASER </strong></p>
<p>Facial telangiectasias are skin lesions on the face that necessarily require successive, simultaneous, and safe treatments such as photocoagulation with laser or pulsed light, which must be performed by an experienced dermatologist.</p>
<p>The 532 nm KTP laser is highly effective for small-diameter superficial vascular lesions, such as facial spider veins. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Telangiectasias</li><li>Rosacea </li><li>Spider veins</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not have any creams applied to the face on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes per area </p>
<p><strong>PAIN: </strong>5/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers</li><li>Patients with skin infections or skin conditions in the area to be treated.</li><li>Pregnancy or breastfeeding </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li></ul>
<ul><li>No swimming pools, steam rooms, saunas, or hot tubs </li></ul>
<ul><li>Apply a healing ointment to the treated area </li></ul>
<ul><li>Do not pick off the scab; let it fall off on its own</li></ul>
<ul><li>Apply sunscreen </li></ul>
<ul><li>Do not scratch the treated area </li></ul>
<ul><li>Do not shave or wax the area, to avoid pigmentation or scarring </li></ul>
<ul><li>Do not wear makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li></ul>
<ul><li>Scab formation </li></ul>
<ul><li>Hyperpigmentation due to improper aftercare </li></ul>
<ul><li><strong>SCLEROTHERAPY </strong></li></ul>
<p>It consists of injecting a solution into the vein with a needle. The sclerotherapy solution causes the vein to become fibrotic. The fibrosis forces the blood to flow through healthy veins. The collapsed vein then disappears.</p>
<p>After sclerotherapy, the treated veins tend to disappear within a few weeks, although sometimes they do not disappear completely. The final result may take a month or more to show. More than one sclerotherapy session is usually required.</p>
<p>Sclerotherapy can treat twisted, dilated veins, known as varicose veins. Varicose veins usually form on the legs. This treatment works best on small varicose veins</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with varicose veins</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not take anticoagulant medications for one week before the session </li></ul>
<ul><li>Do not shave your legs before the session </li></ul>
<ul><li>Do not apply creams to them on the day of the session </li></ul>
<ul><li>Wear loose, comfortable clothing<strong>.</strong></li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>2/10 </p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy</li><li>History of hypercoagulability </li><li>Allergy to any of the agents</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Wearing compression stockings or bandages (usually for about two weeks) will keep pressure on the treated veins.</li><li>Do not shave your legs or apply creams until the area has healed.</li><li>Walk regularly</li><li>Avoid sun exposure for 5 days after the session </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Bruising </li></ul>
<ul><li>Pain</li></ul>
<ul><li>Swelling </li></ul>
<ul><li>Darkening of the skin </li><li>Allergic reaction </li></ul>', NULL, NULL),
(42, 4, 'tratamiento-de-tonificacion-muscular', 'Tratamiento de Tonificación Muscular', NULL, 'Musculptech es el primer y único equipo de estética y médico que combina la emisión Electromagnética Focalizada y la Neuro-estimulación Selectiva de Alta Intensidad. Combina la tecnología de campos magnéticos…', '2025/01/TRATAMIENTO-PARA-TONIFICACION-MUSCULAR-RIONEGRO-1024x684.jpg', '<p>Musculptech es el primer y único equipo de estética y médico que combina la emisión Electromagnética Focalizada y la Neuro-estimulación Selectiva de Alta Intensidad.</p>
<p>Combina la tecnología de campos magnéticos focalizados con neuroestimulación selectiva, lo cual produce un aumento de la fibra muscular hasta un 16%, combinada con la radiofrecuencia bipolar y monopolar, lo cual reduce la grasa focalizada de 19 a 23% de manera simultánea.</p>
<p>El campo electromagnético de 7 TESLAS atraviesa las capas superficiales de la piel y de forma NO INVASIVA interactúa con las neuronas motoras, que posteriormente desencadenan contracciones musculares supramáximas es decir que por acción voluntaria no se pudieran realizar. Dichas contrataciones inducen volumen, tonificación y marcación muscular.</p>
<p>Esta avanzada tecnología, logra realizar y producir 30.000 contracciones supra máximas en sesiones de 30 minutos, lo cual es equivalente como si estuvieras haciendo 30.000 abdominales o sentadillas la cual nos ayuda el aumento de la fibra muscular, logrando así corregir la diástasis abdominal, tonificar los músculos del abdomen, los glúteos, las piernas y los brazos.</p>
<p>Con esta tecnología, podemos tratar diferentes zonas o grupos musculares como brazos: biceps, triceps, hombros, espalda, abdomen, glúteos, pantorrillas, y muslos y pacientes post parto.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean tonificar </li></ul>
<ul><li>Pacientes que tiene rutina de ejercicio activa y desean mantener los resultados </li></ul>
<ul><li>Pacientes post partos (Mejoramiento de diástasis abdominal)</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Consumir proteína una hora antes </li></ul>
<ul><li>No estar en periodo menstrual </li></ul>
<ul><li>No estar con el estómago llego al momento de la sesión </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos por zona </p>
<p><strong>DOLOR: </strong>2/10 </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o lactancia.</li></ul>
<ul><li>Pacientes con implantes metálicos o electrónicos (anillo anticonceptivo metálico, marcapasos cardíaco, desfibrilador cardíaco, estimulador nervioso, bomba de fármacos, clips metálicos).</li><li>Pacientes con tromboflebitis, enfermedades cerebrovasculares (pacientes con ictus), lesiones cerebrales o con cirugía cerebral.</li><li>Biopolímeros o implantes en los glúteos si es el grupo muscular que se quiere tratar. Material de osteosíntesis en la zona a tratar.</li><li>Hernia y malla abdominal.</li><li>Lipectomía abdominal (se podrá hacer el tratamiento pasados 6 meses de la cirugía).</li><li>Pacientes con enfermedades cardíacas, hipertensión, tiroides, tumor maligno, insuficiencia renal, epilepsia, pueden utilizar el tratamiento, pero con una mayor precaución y con prescripción de su médico tratante.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>ingerir alimentos una hora después de terminar cada sesión, alimentos altos en proteína </li></ul>
<ul><li>llevar una dieta rica en proteína</li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>no saltarse las sesiones, se deben hacer mínimo dia por medio y 3 sesiones semanales.</li></ul>
<ul><li>Tomar abundante liquido preferiblemente agua </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li><li>Avisar oportunamente de cualquier cambio que no haya sido explicado.</li><li>Si asiste al gimnasio, se recomienda no trabajar el mismo grupo muscular tratado, las siguientes 24 hrs.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Fatiga y dolor muscular </li></ul>
<ul><li>Enrojecimiento leve</li></ul>', 1, 1, 1, 0, 1, 420, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Muscle Toning Treatment', NULL, 'Musculptech is the first and only aesthetic and medical device that combines Focused Electromagnetic emission and High-Intensity Selective Neurostimulation. It combines focused magnetic field technology…', '<p>Musculptech is the first and only aesthetic and medical device that combines Focused Electromagnetic emission and High-Intensity Selective Neurostimulation.</p>
<p>It combines focused magnetic field technology with selective neurostimulation, which increases muscle fiber by up to 16%, together with bipolar and monopolar radiofrequency, which simultaneously reduces localized fat by 19 to 23%.</p>
<p>The 7-TESLA electromagnetic field passes through the superficial layers of the skin and NON-INVASIVELY interacts with the motor neurons, which then trigger supramaximal muscle contractions, meaning contractions that could not be achieved voluntarily. These contractions build muscle volume, tone, and definition.</p>
<p>This advanced technology produces 30,000 supramaximal contractions in 30-minute sessions, the equivalent of doing 30,000 crunches or squats. This helps increase muscle fiber, thereby correcting abdominal diastasis and toning the muscles of the abdomen, buttocks, legs, and arms.</p>
<p>With this technology, we can treat different areas or muscle groups, such as the arms (biceps, triceps), shoulders, back, abdomen, buttocks, calves, and thighs, as well as postpartum patients.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to tone up </li></ul>
<ul><li>Patients with an active exercise routine who want to maintain their results </li></ul>
<ul><li>Postpartum patients (improvement of abdominal diastasis)</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Eat protein one hour before </li></ul>
<ul><li>Do not be on your menstrual period </li></ul>
<ul><li>Do not come to the session on a full stomach </li></ul>
<p><strong>DURATION: </strong>30 minutes per area </p>
<p><strong>PAIN: </strong>2/10 </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding.</li></ul>
<ul><li>Patients with metal or electronic implants (metal contraceptive ring, cardiac pacemaker, cardiac defibrillator, nerve stimulator, drug pump, metal clips).</li><li>Patients with thrombophlebitis, cerebrovascular disease (stroke patients), brain injuries, or a history of brain surgery.</li><li>Biopolymers or implants in the buttocks, if that is the muscle group to be treated. Osteosynthesis hardware in the area to be treated.</li><li>Hernia and abdominal mesh.</li><li>Abdominal lipectomy (treatment may be performed once 6 months have passed since surgery).</li><li>Patients with heart disease, hypertension, thyroid disease, malignant tumors, kidney failure, or epilepsy may use the treatment, but with greater caution and with a prescription from their treating physician.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise </li></ul>
<ul><li>Eat high-protein foods one hour after finishing each session </li></ul>
<ul><li>Follow a protein-rich diet</li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Do not skip sessions; they should be done at least every other day, with 3 sessions per week.</li></ul>
<ul><li>Drink plenty of fluids, preferably water </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>If you experience pain, heat, persistent redness, scabs, or linear marks in the area, see your doctor and let them know.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li><li>Promptly report any change that has not been explained to you.</li><li>If you go to the gym, avoid working the same treated muscle group for the next 24 hours.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Muscle fatigue and soreness </li></ul>
<ul><li>Mild redness</li></ul>', NULL, NULL),
(43, 4, 'tratamientos-para-gluteos', 'Tratamientos para Glúteos', NULL, 'Los tratamientos para glúteos en medicina estética están diseñados para mejorar su forma, firmeza, volumen y textura sin necesidad de cirugía, adaptándose a los objetivos estéticos de cada paciente.', '2025/01/TRATAMIENTO-PARA-GLUTEOS-RIONEGRO-1024x684.jpg', '<p>Los tratamientos para glúteos en medicina estética están diseñados para mejorar su forma, firmeza, volumen y textura sin necesidad de cirugía, adaptándose a los objetivos estéticos de cada paciente.</p>', '<p><strong>CON VACUM</strong></p>
<p>Vacumterapia en glúteos: Se emplea para levantar y aumentar el tejido muscular. Evita la flacidez de los glúteos a través de accesorios de gran tamaño, y moldea la grasa acumulada en esta zona.</p>
<p><strong>INDICACIONES: </strong></p>
<ul><li>Pacientes que quiere mejorar la apariencia del glúteo</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>no tener aplicado ningún tipo de cremas en la zona el día de la sesión</li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Piel sensible </li></ul>
<ul><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días</li></ul>
<ul><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li></ul>
<ul><li>no broncearse en caso de equimosis </li></ul>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>Picazón leve</li><li>Irritación </li><li>Equimosis </li></ul>
<p><strong>CON MUSCULPTECH NEO </strong></p>
<p>Musculptech es el primer y único equipo de estética y médico que combina la emisión Electromagnética Focalizada y la Neuro-estimulación Selectiva de Alta Intensidad.</p>
<p>Combina la tecnología de campos magnéticos focalizados con neuroestimulación selectiva, lo cual produce un aumento de la fibra muscular hasta un 16%, combinada con la radiofrecuencia bipolar y monopolar, lo cual reduce la grasa focalizada de 19 a 23% de manera simultánea.</p>
<p>El campo electromagnético de 7 TESLAS atraviesa las capas superficiales de la piel y de forma NO INVASIVA interactúa con las neuronas motoras, que posteriormente desencadenan contracciones musculares supramáximas es decir que por acción voluntaria no se pudieran realizar. Dichas contrataciones inducen volumen, tonificación y marcación muscular.</p>
<p>Esta avanzada tecnología, logra realizar y producir 30.000 contracciones supra máximas en sesiones de 30 minutos, lo cual es equivalente como si estuvieras haciendo 30.000 abdominales o sentadillas la cual nos ayuda el aumento de la fibra muscular, tonificar los músculos de los glúteos.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean tonificar los gluteos </li></ul>
<ul><li>Pacientes que tiene rutina de ejercicio activa y desean mantener los resultados </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Consumir proteína una hora antes </li></ul>
<ul><li>No estar en periodo menstrual </li></ul>
<ul><li>No estar con el estómago llego al momento de la sesión </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos por zona </p>
<p><strong>DOLOR: </strong>2/10 </p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o lactancia.</li></ul>
<ul><li>Pacientes con implantes metálicos o electrónicos (anillo anticonceptivo metálico, marcapasos cardíaco, desfibrilador cardíaco, estimulador nervioso, bomba de fármacos, clips metálicos).</li><li>Pacientes con tromboflebitis, enfermedades cerebrovasculares (pacientes con ictus), lesiones cerebrales o con cirugía cerebral.</li><li>Biopolímeros o implantes en los glúteos si es el grupo muscular que se quiere tratar. Material de osteosíntesis en la zona a tratar.</li><li>Hernia y malla abdominal.</li><li>Lipectomía abdominal (se podrá hacer el tratamiento pasados 6 meses de la cirugía).</li><li>Pacientes con enfermedades cardíacas, hipertensión, tiroides, tumor maligno, insuficiencia renal, epilepsia, pueden utilizar el tratamiento, pero con una mayor precaución y con prescripción de su médico tratante.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>ingerir alimentos una hora después de terminar cada sesión, alimentos altos en proteína </li></ul>
<ul><li>llevar una dieta rica en proteína</li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>no saltarse las sesiones, se deben hacer mínimo dia por medio y 3 sesiones semanales.</li></ul>
<ul><li>Tomar abundante liquido preferiblemente agua </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li><li>Avisar oportunamente de cualquier cambio que no haya sido explicado.</li><li>Si asiste al gimnasio, se recomienda no trabajar el mismo grupo muscular tratado, las siguientes 24 hrs.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Fatiga y dolor muscular </li></ul>
<ul><li>Enrojecimiento leve</li></ul>', 1, 0, 1, 0, 1, 430, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Buttock Treatments', NULL, 'Buttock treatments in aesthetic medicine are designed to improve shape, firmness, volume and texture without surgery, tailored to each patient''s aesthetic goals.', '<p>Buttock treatments in aesthetic medicine are designed to improve shape, firmness, volume and texture without surgery, tailored to each patient''s aesthetic goals.</p>', '<p><strong>WITH VACUUM THERAPY</strong></p>
<p>Buttock vacuum therapy: Used to lift and increase muscle tissue. It helps prevent buttock laxity using large attachments, and it contours the fat accumulated in this area.</p>
<p><strong>INDICATIONS: </strong></p>
<ul><li>Patients who want to improve the appearance of their buttocks</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any type of cream to the area on the day of the session</li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Sensitive skin </li></ul>
<ul><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days</li></ul>
<ul><li>Do not use any creams that have not been recommended by the doctor </li></ul>
<ul><li>Do not tan if bruising occurs </li></ul>
<ul><li>Exercise regularly </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Mild itching</li><li>Irritation </li><li>Bruising </li></ul>
<p><strong>WITH MUSCULPTECH NEO </strong></p>
<p>Musculptech is the first and only aesthetic and medical device that combines Focused Electromagnetic emission with High-Intensity Selective Neurostimulation.</p>
<p>It combines focused magnetic field technology with selective neurostimulation, which increases muscle fiber by up to 16%, together with bipolar and monopolar radiofrequency, which simultaneously reduces localized fat by 19 to 23%.</p>
<p>The 7-TESLA electromagnetic field passes through the superficial layers of the skin and NON-INVASIVELY interacts with the motor neurons, which then trigger supramaximal muscle contractions, that is, contractions that could not be achieved voluntarily. These contractions build muscle volume, tone and definition.</p>
<p>This advanced technology produces 30,000 supramaximal contractions in 30-minute sessions, the equivalent of doing 30,000 crunches or squats, which helps increase muscle fiber and tone the gluteal muscles.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to tone their buttocks </li></ul>
<ul><li>Patients with an active exercise routine who want to maintain their results </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Eat protein one hour before </li></ul>
<ul><li>Do not be on your menstrual period </li></ul>
<ul><li>Do not come to the session on a full stomach </li></ul>
<p><strong>DURATION: </strong>30 minutes per area </p>
<p><strong>PAIN: </strong>2/10 </p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding.</li></ul>
<ul><li>Patients with metal or electronic implants (metal contraceptive ring, cardiac pacemaker, cardiac defibrillator, nerve stimulator, drug pump, metal clips).</li><li>Patients with thrombophlebitis, cerebrovascular disease (stroke patients), brain injuries or previous brain surgery.</li><li>Biopolymers or implants in the buttocks if that is the muscle group to be treated. Osteosynthesis hardware in the treatment area.</li><li>Hernia and abdominal mesh.</li><li>Abdominal lipectomy (treatment may be performed 6 months after surgery).</li><li>Patients with heart disease, hypertension, thyroid disease, malignant tumors, kidney failure or epilepsy may undergo the treatment, but with greater caution and with a prescription from their treating physician.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Eat one hour after finishing each session, choosing high-protein foods </li></ul>
<ul><li>Follow a protein-rich diet</li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Do not skip sessions; they should be done at least every other day, with 3 sessions per week.</li></ul>
<ul><li>Drink plenty of fluids, preferably water </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>If you experience pain, heat, persistent redness, scabs or linear marks in the area, consult and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li><li>Promptly report any change that has not been explained to you.</li><li>If you go to the gym, it is recommended not to work the same treated muscle group for the following 24 hours.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Muscle fatigue and soreness </li></ul>
<ul><li>Mild redness</li></ul>', NULL, NULL),
(44, 4, 'postquirurgicos', 'Postquirúrgicos', NULL, 'Los tratamientos postquirúrgicos en medicina estética están diseñados para acelerar la recuperación, reducir molestias y optimizar los resultados de procedimientos como liposucción, abdominoplastia, aumento de…', '2025/01/POSQUIRURGICOS-RIONEGRO-683x1024.jpg', '<p>Los tratamientos postquirúrgicos en medicina estética están diseñados para acelerar la recuperación, reducir molestias y optimizar los resultados de procedimientos como liposucción, abdominoplastia, aumento de glúteos, entre otros.</p>', '<p><strong>CON CONTOURPRO</strong></p>
<p>Contour pro por medio de su radiofrecuencia monopolar, logra activar la circulación sanguínea y reactivar los mecanismos celulares alterados responsables de diferentes problemas estéticos como son, flacidez, fibrosis, celulitis entre otros.</p>
<p>Si necesitas un post operatorio este dispositivo es ideal; activa el colágeno y elastina de la zona tratada para obtener piel firme y tensa ayudando a mejorar la inflamación, el dolor y activando el drenaje linfático. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes post quirúrgicos</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Tomar un vaso de agua antes de la sesión </li></ul>
<ul><li>Tener la piel limpia el día de la sesión</li></ul>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos dependiendo de la zona a tratar </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Pequeñas costras o ampollas </li></ul>
<p><strong>CON PRESOTERAPIA </strong></p>
<p>La presoterapia realiza un drenaje linfático mecánico que mejora la circulación sanguínea y linfática. Gracias a esto disminuirá la retención de líquidos y además se eliminan grasas y toxinas, algo necesario tras una liposucción.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes post quirúrgicos </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>1/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Padecer de cualquier tipo de cáncer.</li><li>Sufrir procesos infecciosos sistémicos.</li><li>Tener insuficiencia renal.</li><li>Alteraciones renales graves o moderadas</li><li>Alteraciones cardiacas, coronarias y arteriales</li><li>Medicación con anticoagulantes</li><li>Edema pulmonar cardiaco</li><li>Cirrosis hepática</li><li>Cirugía mayor reciente</li><li>Balones intragásticos, bypass digestivos</li><li>Fracturas no consolidadas, artritis inflamatorias</li><li>Embarazo</li><li>Trombosis venosa profunda, tromboflebitis y problemas circulatorios severos o graves.</li><li>Insuficiencias cardíacas, uso de marcapaso o insuficiencias renales.</li></ul>
<ul><li>Infecciones o lesiones de la piel.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantenerse bien hidratados para facilitar al cuerpo la eliminación de toxinas y favorecer a una correcta circulación de líquidos.</li><li>Realizar actividad física suave, evitando la actividad intensa o de impacto. La finalidad es siempre la de propiciar la circulación y evitar presión en las áreas tratadas.</li><li>Evitar la exposición al sol o a fuentes de calor y a la fricción de las prendas de vestir, utilizando ropa cómoda y holgada.</li><li>Elegir una dieta saludable y evitar el consumo de alcohol y tabaco.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Sensación de presión excesiva durante la sesión </li><li>Incomodidad en las extremidades</li></ul>', 1, 1, 1, 0, 1, 440, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Post-Surgical Treatments', NULL, 'Post-surgical treatments in aesthetic medicine are designed to speed up recovery, reduce discomfort and optimize the results of procedures such as liposuction, abdominoplasty, buttock augmentation…', '<p>Post-surgical treatments in aesthetic medicine are designed to speed up recovery, reduce discomfort and optimize the results of procedures such as liposuction, abdominoplasty and buttock augmentation, among others.</p>', '<p><strong>WITH CONTOURPRO</strong></p>
<p>Using monopolar radiofrequency, Contour Pro activates blood circulation and reactivates the altered cellular mechanisms responsible for various aesthetic concerns such as skin laxity, fibrosis and cellulite, among others.</p>
<p>If you need post-operative care, this device is ideal: it activates collagen and elastin in the treated area for firm, taut skin, helping to reduce swelling and pain while stimulating lymphatic drainage. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Post-surgical patients</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Drink a glass of water before the session </li></ul>
<ul><li>Have clean skin on the day of the session</li></ul>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes, depending on the treatment area </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or put it in contact with cold sources, ice packs or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs or linear marks in the area, consult and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Small scabs or blisters </li></ul>
<p><strong>WITH PRESSOTHERAPY </strong></p>
<p>Pressotherapy performs mechanical lymphatic drainage that improves blood and lymphatic circulation. As a result, fluid retention is reduced and fats and toxins are eliminated, which is necessary after liposuction.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Post-surgical patients </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>1/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Any type of cancer.</li><li>Systemic infections.</li><li>Kidney failure.</li><li>Severe or moderate kidney disorders</li><li>Heart, coronary and arterial disorders</li><li>Anticoagulant medication</li><li>Cardiogenic pulmonary edema</li><li>Liver cirrhosis</li><li>Recent major surgery</li><li>Intragastric balloons, gastric bypass</li><li>Unhealed fractures, inflammatory arthritis</li><li>Pregnancy</li><li>Deep vein thrombosis, thrombophlebitis and severe circulatory problems.</li><li>Heart failure, use of a pacemaker or kidney failure.</li></ul>
<ul><li>Skin infections or lesions.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Stay well hydrated to help your body eliminate toxins and support proper fluid circulation.</li><li>Do gentle physical activity, avoiding intense or high-impact exercise. The goal is always to promote circulation and avoid pressure on the treated areas.</li><li>Avoid exposure to the sun or heat sources and friction from clothing by wearing comfortable, loose-fitting clothes.</li><li>Choose a healthy diet and avoid alcohol and tobacco.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Sensation of excessive pressure during the session </li><li>Discomfort in the limbs</li></ul>', NULL, NULL),
(45, 5, 'tratamientos-para-incontinencia-urinaria', 'Tratamientos para Incontinencia Urinaria', NULL, 'La silla cushion de nuestro equipo musculptech produce contrataciones para entrenar a los músculos del piso pélvico logrando tonificar el piso pélvico, mejorando síntomas como incontinencia urinaria de esfuerzo, por…', '2025/01/TRATAMIENTOS-PARA-INCONTINENCIA-URINARIA-RIONEGRO-1024x684.jpg', '<p>La silla cushion de nuestro equipo musculptech produce contrataciones para entrenar a los músculos del piso pélvico logrando tonificar el piso pélvico, mejorando síntomas como incontinencia urinaria de esfuerzo, por estrés, o mixta, flacidez vaginal, Dolores vaginales. Este es un tratamiento ambulatorio, no invasivo, no doloroso y sin efectos secundarios.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con incontinencia urinaria</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir con ropa cómoda </li><li>Retirarse joyas antes de indicar la sesión </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>1/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Embarazo o lactancia.</li></ul>
<ul><li>Pacientes con implantes metálicos o electrónicos (anillo anticonceptivo metálico, marcapasos cardíaco, desfibrilador cardíaco, estimulador nervioso, bomba de fármacos, clips metálicos).</li><li>Pacientes con tromboflebitis, enfermedades cerebrovasculares (pacientes con ictus), lesiones cerebrales o con cirugía cerebral.</li><li>Biopolímeros o implantes en los glúteos si es el grupo muscular que se quiere tratar. Material de osteosíntesis en la zona a tratar.</li><li>Hernia y malla abdominal.</li><li>Lipectomía abdominal (se podrá hacer el tratamiento pasados 6 meses de la cirugía).</li><li>Pacientes con enfermedades cardíacas, hipertensión, tiroides, tumor maligno, insuficiencia renal, epilepsia, pueden utilizar el tratamiento, pero con una mayor precaución y con prescripción de su médico tratante.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>no saltarse las sesiones, se deben hacer mínimo dia por medio y 3 sesiones semanales.</li></ul>
<ul><li>Tomar abundante liquido preferiblemente agua </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li><li>Avisar oportunamente de cualquier cambio que no haya sido explicado.</li><li>Si asiste al gimnasio, se recomienda no trabajar el mismo grupo muscular tratado, las siguientes 24 hrs.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Fatiga y dolor muscular </li></ul>
<ul><li>Enrojecimiento leve </li></ul>
<p><strong>CON CONTOUR PRO </strong></p>
<p>Nuestro equipo monopolar y bipolar contour pro es una radiofrecuencia que nos ayuda a realizar un rejuvenecimiento y tensado vaginal sin cirugía, mejora la resequedad vaginal, mejora el dolor al momento de la relación sexual, mejor la incontinencia urinaria, disminuye el dolor pélvico crónico, minimiza la resequedad o atrofia por la menopausia </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con incontinencia urinaria </li><li>Paciente que desean mejorar la apariencia de su zona genital </li><li>Pacientes con dolores pélvicos crónicos </li><li>Pacientes que resequedad vaginal </li><li>Pacientes con molestias en las relaciones sexuales </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li><li>Sensación de calor</li></ul>', 1, 1, 1, 0, 1, 450, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Urinary Incontinence Treatments', NULL, 'The Cushion chair of our Musculptech device produces contractions that train the pelvic floor muscles, toning the pelvic floor and improving symptoms such as stress or mixed urinary incontinence…', '<p>The Cushion chair of our Musculptech device produces contractions that train the pelvic floor muscles, toning the pelvic floor and improving symptoms such as stress or mixed urinary incontinence, vaginal laxity and vaginal pain. This is an outpatient, non-invasive, painless treatment with no side effects.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with urinary incontinence</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Wear comfortable clothing </li><li>Remove jewelry before starting the session </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>1/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Pregnancy or breastfeeding.</li></ul>
<ul><li>Patients with metal or electronic implants (metal contraceptive ring, cardiac pacemaker, cardiac defibrillator, nerve stimulator, drug pump, metal clips).</li><li>Patients with thrombophlebitis, cerebrovascular disease (stroke patients), brain injuries or previous brain surgery.</li><li>Biopolymers or implants in the buttocks if that is the muscle group to be treated. Osteosynthesis hardware in the treatment area.</li><li>Hernia and abdominal mesh.</li><li>Abdominal lipectomy (treatment may be performed 6 months after surgery).</li><li>Patients with heart disease, hypertension, thyroid disease, malignant tumors, kidney failure or epilepsy may undergo the treatment, but with greater caution and with a prescription from their treating physician.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Do not skip sessions; they should be done at least every other day, with 3 sessions per week.</li></ul>
<ul><li>Drink plenty of fluids, preferably water </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>If you experience pain, heat, persistent redness, scabs or linear marks in the area, consult and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li><li>Promptly report any change that has not been explained to you.</li><li>If you go to the gym, it is recommended not to work the same treated muscle group for the following 24 hours.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Muscle fatigue and soreness </li></ul>
<ul><li>Mild redness </li></ul>
<p><strong>WITH CONTOUR PRO </strong></p>
<p>Our Contour Pro monopolar and bipolar device is a radiofrequency treatment that allows us to perform non-surgical vaginal rejuvenation and tightening. It improves vaginal dryness, reduces pain during intercourse, improves urinary incontinence, decreases chronic pelvic pain and minimizes menopause-related dryness or atrophy </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with urinary incontinence </li><li>Patients who want to improve the appearance of their genital area </li><li>Patients with chronic pelvic pain </li><li>Patients with vaginal dryness </li><li>Patients with discomfort during intercourse </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or put it in contact with cold sources, ice packs or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs or linear marks in the area, consult and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li><li>Sensation of warmth</li></ul>', NULL, NULL),
(46, 5, 'tratamiento-de-rejuvenecimiento-vaginal-y-vulvar', 'Rejuvenecimiento Vaginal y Vulvar', NULL, 'El tratamiento de rejuvenecimiento vaginal y vulvar en medicina estética busca mejorar la apariencia, funcionalidad y salud de la zona íntima femenina mediante técnicas no invasivas como láser, radiofrecuencia o…', '2025/01/TRATAMIENTOS-REJUVENECIMIENTO-VAGINAL-Y-VULVAR-RIONEGRO-1024x647.jpg', '<p>El tratamiento de rejuvenecimiento vaginal y vulvar en medicina estética busca mejorar la apariencia, funcionalidad y salud de la zona íntima femenina mediante técnicas no invasivas como láser, radiofrecuencia o infiltraciones, ofreciendo beneficios tanto estéticos como médicos.</p>', '<p><strong>CON CONTOUR PRO </strong></p>
<p>Nuestro equipo monopolar y bipolar contour pro es una radiofrecuencia que nos ayuda a realizar un rejuvenecimiento y tensado vaginal sin cirugía, mejora la resequedad vaginal, mejora el dolor al momento de la relación sexual, mejor la incontinencia urinaria, disminuye el dolor pélvico crónico, minimiza la resequedad o atrofia por la menopausia </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con incontinencia urinaria </li><li>Paciente que desean mejorar la apariencia de su zona genital </li><li>Pacientes con dolores pélvicos crónicos </li><li>Pacientes que resequedad vaginal </li><li>Pacientes con molestias en las relaciones sexuales </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Asistir con ropa cómoda </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>2/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos, desfibriladores o cardioversores.</li><li>Pacientes con cardiapatias graves</li><li>Antecedentes de cáncer </li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia</li><li>Pacientes con alteración de la coagulación </li><li>Pacientes con prótesis metálicas </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>realizar ejercicio </li></ul>
<ul><li>llevar una dieta balanceada </li></ul>
<ul><li>seguir instrucciones de la doctora </li></ul>
<ul><li>Tomar abundante liquido </li></ul>
<ul><li>Evite la exposición solar y uso de cámaras de bronceo </li></ul>
<ul><li>No manipule el área ni la ponga en contacto con fuentes de frio, paquetes de hielo o compresas posterior al día del procedimiento.</li><li>Si presenta dolor, calor, enrojecimiento persistente, costras o lesiones lineales en el área, consulte e informe al médico.</li><li>No realizar ningún tipo de depilación en la zona tratada posterior al procedimiento.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento leve</li></ul>
<ul><li>Leve picazón</li></ul>
<ul><li>Sensación de calor </li></ul>
<p><strong>CON LÁSER DE CO2 </strong></p>
<p>En la zona a tratar se aplica luz láser, que se transforma en calor para mejorar la absorción de agua, el colágeno y el suelo pélvico, sin dañar los tejidos circundantes. Es un procedimiento muy efectivo, seguro y cómodo, sin riesgos, ni complicaciones, que está enfocado en mejorar la calidad de vida en pacientes. </p>
<p>El tratamiento con láser ayuda además a rediseñar y rejuvenecer el aspecto de los genitales externos, consiguiendo mayor uniformidad y simetría</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con problemas como el síndrome genitourinario de la menopausia</li><li>atrofia vaginal</li><li>sequedad vaginal</li><li>vaginitis recurrente</li><li>alteraciones de pigmentación</li><li> hiperlaxitud o relajación vaginal</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tomar antiinflamatorios ni relajantes musculares 1 semana antes de la sesión </li><li>no tener sangrado por menstruación </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>4/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Enfermedades en período activo (SIDA, tuberculosis, hepatitis).</li><li>Enfermedades de la sangre, trastornos hemorrágicos y diversas tendencias de sangrado (hemorragia cerebral, hemorragia estomacal, hemorragia uterina).</li><li>Enfermedad cardiaca grave (insuficiencia cardiaca, infarto de miocardio, enfermedad cardiaca congénita, periodo de recuperación de la miocarditis aguda, síndrome de WPW, fibrilación auricular, fibrilación ventricular).</li><li>Pacientes neurológicos con enfermedades mentales graves (histeria, esquizofrenia etc..).</li><li>Cirrosis avanzada, necrosis hepática, insuficiencia renal, insuficiencia pulmonar o bronquiectasia.</li><li>Debilidad física extrema.</li><li>Periodo menstrual, si el sangrado es muy abundante.</li><li>Pacientes con hipotensión, hipertensión, hipoglucemia, anemia o enfermedad de trombocitopenia.</li><li>Trastornos sensoriales de la piel.</li><li>Alergias graves.</li><li>Procesos infecciosos.</li><li>Embarazo y lactancia.</li><li>Cáncer.</li><li>Alteraciones de la coagulación.</li><li>Epilepsia</li><li>Cuadro febril.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No tomar antiinflamatorios ni relajantes musculares 1 semana después de la sesión </li><li>Se recomienda guardar como mínimo de 7 a 10 días de reposo antes de volver a mantener relaciones sexuales. Este aspecto dependerá del estado de recuperación de cada paciente y de las recomendaciones médicas dadas por el especialista.</li><li>No tocar ni rozar las zonas tratadas durante el proceso de curación.</li><li>Evitar el contacto con el agua durante las primeras 24 horas. Pasadas estas 24 horas, la paciente se puede duchar el cuerpo y el pelo, y lavar la zona pero debe evitar el agua caliente y debe secarse a toque no brucamente </li><li>No piscina, playa, spa, bañera, etc.</li><li>No ingerir comidas picantes o excitantes durante las dos semanas posteriores al tratamiento.</li><li>Hidratarse bien, comer alimentos saludables </li><li>evitar beber alcohol.</li><li>Evitar el calor excesivo en la zona durante el proceso de curación.</li><li>Evitar ejercicios fuertes durante una semana.</li><li>Evitar irritantes ambientales durante el proceso de curación, como por ejemplo polvo, suciedad, aerosoles o productos de limpieza.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>hinchazón </li><li>presencia de un color rosado en la zona que ha sido expuesta al láser</li><li>sensación de quemazón </li><li>pequeñas costras</li></ul>', 1, 0, 1, 0, 1, 460, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Vaginal and Vulvar Rejuvenation', NULL, 'Vaginal and vulvar rejuvenation in aesthetic medicine aims to improve the appearance, function and health of the female intimate area using non-invasive techniques such as laser, radiofrequency or…', '<p>Vaginal and vulvar rejuvenation in aesthetic medicine aims to improve the appearance, function and health of the female intimate area using non-invasive techniques such as laser, radiofrequency or injections, offering both aesthetic and medical benefits.</p>', '<p><strong>WITH CONTOUR PRO </strong></p>
<p>Our Contour Pro monopolar and bipolar device is a radiofrequency treatment that allows us to perform non-surgical vaginal rejuvenation and tightening. It improves vaginal dryness, reduces pain during intercourse, improves urinary incontinence, decreases chronic pelvic pain and minimizes menopause-related dryness or atrophy </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with urinary incontinence </li><li>Patients who want to improve the appearance of their genital area </li><li>Patients with chronic pelvic pain </li><li>Patients with vaginal dryness </li><li>Patients with discomfort during intercourse </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Wear comfortable clothing </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>2/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers, defibrillators or cardioverters.</li><li>Patients with severe heart disease</li><li>History of cancer </li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding</li><li>Patients with blood clotting disorders </li><li>Patients with metal prostheses </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Exercise regularly </li></ul>
<ul><li>Follow a balanced diet </li></ul>
<ul><li>Follow the doctor''s instructions </li></ul>
<ul><li>Drink plenty of fluids </li></ul>
<ul><li>Avoid sun exposure and tanning beds </li></ul>
<ul><li>Do not handle the area or put it in contact with cold sources, ice packs or compresses after the day of the procedure.</li><li>If you experience pain, heat, persistent redness, scabs or linear marks in the area, consult and inform your doctor.</li><li>Do not perform any type of hair removal on the treated area after the procedure.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild redness</li></ul>
<ul><li>Mild itching</li></ul>
<ul><li>Sensation of warmth </li></ul>
<p><strong>WITH CO2 LASER </strong></p>
<p>Laser light is applied to the treatment area and converted into heat to improve water absorption, collagen and the pelvic floor, without damaging the surrounding tissue. It is a very effective, safe and comfortable procedure, without risks or complications, focused on improving patients'' quality of life. </p>
<p>Laser treatment also helps reshape and rejuvenate the appearance of the external genitalia, achieving greater uniformity and symmetry</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with conditions such as genitourinary syndrome of menopause</li><li>Vaginal atrophy</li><li>Vaginal dryness</li><li>Recurrent vaginitis</li><li>Pigmentation changes</li><li>Vaginal hyperlaxity or relaxation</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not take anti-inflammatories or muscle relaxants for 1 week before the session </li><li>Do not be menstruating at the time of the session </li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>4/10 with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active diseases (AIDS, tuberculosis, hepatitis).</li><li>Blood diseases, bleeding disorders and various bleeding tendencies (cerebral hemorrhage, gastric bleeding, uterine bleeding).</li><li>Severe heart disease (heart failure, myocardial infarction, congenital heart disease, recovery period after acute myocarditis, WPW syndrome, atrial fibrillation, ventricular fibrillation).</li><li>Neurological patients with severe mental illness (hysteria, schizophrenia, etc.).</li><li>Advanced cirrhosis, liver necrosis, kidney failure, respiratory failure or bronchiectasis.</li><li>Extreme physical weakness.</li><li>Menstrual period, if bleeding is very heavy.</li><li>Patients with hypotension, hypertension, hypoglycemia, anemia or thrombocytopenia.</li><li>Skin sensory disorders.</li><li>Severe allergies.</li><li>Infections.</li><li>Pregnancy and breastfeeding.</li><li>Cancer.</li><li>Blood clotting disorders.</li><li>Epilepsy</li><li>Fever.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not take anti-inflammatories or muscle relaxants for 1 week after the session </li><li>It is recommended to wait at least 7 to 10 days before resuming sexual intercourse. This will depend on each patient''s recovery and on the medical recommendations given by the specialist.</li><li>Do not touch or rub the treated areas during the healing process.</li><li>Avoid contact with water during the first 24 hours. After 24 hours, the patient may shower and wash her hair and clean the area, but should avoid hot water and pat the area dry gently rather than rubbing </li><li>No pools, beaches, spas, bathtubs, etc.</li><li>Do not eat spicy or stimulating foods for two weeks after the treatment.</li><li>Stay well hydrated and eat healthy foods </li><li>Avoid drinking alcohol.</li><li>Avoid excessive heat in the area during the healing process.</li><li>Avoid strenuous exercise for one week.</li><li>Avoid environmental irritants during the healing process, such as dust, dirt, aerosols or cleaning products.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Swelling </li><li>A pinkish color in the area exposed to the laser</li><li>Burning sensation </li><li>Small scabs</li></ul>', NULL, NULL),
(47, 5, 'despigmentacion-de-zona-intima-rionegro', 'Despigmentación de Zona Íntima', NULL, 'La despigmentación de la zona íntima en medicina estética es un tratamiento no invasivo que busca aclarar el tono de la piel en áreas como la vulva, ingles, perianal o pubis, mejorando su apariencia y uniformidad de…', '2025/01/DESPIGMENTACION-DE-ZONA-INTIMA-RIONEGRO-1-1024x683.jpg', '<p>La despigmentación de la zona íntima en medicina estética es un tratamiento no invasivo que busca aclarar el tono de la piel en áreas como la vulva, ingles, perianal o pubis, mejorando su apariencia y uniformidad de color.</p>', '<p><strong>CON LÁSER DE CO2 </strong></p>
<p>En la zona a tratar se aplica luz láser, que se transforma en calor para mejorar la absorción de agua, el colágeno y el suelo pélvico, sin dañar los tejidos circundantes. Es un procedimiento muy efectivo, seguro y cómodo, sin riesgos, ni complicaciones, que está enfocado en mejorar la calidad de vida en pacientes. </p>
<p>El tratamiento con láser ayuda además a rediseñar y rejuvenecer el aspecto de los genitales externos, consiguiendo mayor uniformidad y simetría</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con pigmentación en zonas íntima</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tomar antiinflamatorios ni relajantes musculares 1 semana antes de la sesión </li><li>no tener sangrado por menstruación </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>4/10 anestesia tópica</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Enfermedades en período activo (SIDA, tuberculosis, hepatitis).</li><li>Enfermedades de la sangre, trastornos hemorrágicos y diversas tendencias de sangrado (hemorragia cerebral, hemorragia estomacal, hemorragia uterina).</li><li>Enfermedad cardiaca grave (insuficiencia cardiaca, infarto de miocardio, enfermedad cardiaca congénita, periodo de recuperación de la miocarditis aguda, síndrome de WPW, fibrilación auricular, fibrilación ventricular).</li><li>Pacientes neurológicos con enfermedades mentales graves (histeria, esquizofrenia etc..).</li><li>Cirrosis avanzada, necrosis hepática, insuficiencia renal, insuficiencia pulmonar o bronquiectasia.</li><li>Debilidad física extrema.</li><li>Periodo menstrual, si el sangrado es muy abundante.</li><li>Pacientes con hipotensión, hipertensión, hipoglucemia, anemia o enfermedad de trombocitopenia.</li><li>Trastornos sensoriales de la piel.</li><li>Alergias graves.</li><li>Procesos infecciosos.</li><li>Embarazo y lactancia.</li><li>Cáncer.</li><li>Alteraciones de la coagulación.</li><li>Epilepsia</li><li>Cuadro febril.</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No tomar antiinflamatorios ni relajantes musculares 1 semana después de la sesión </li><li>Se recomienda guardar como mínimo de 7 a 10 días de reposo antes de volver a mantener relaciones sexuales. Este aspecto dependerá del estado de recuperación de cada paciente y de las recomendaciones médicas dadas por el especialista.</li><li>No tocar ni rozar las zonas tratadas durante el proceso de curación.</li><li>Evitar el contacto con el agua durante las primeras 24 horas. Pasadas estas 24 horas, la paciente se puede duchar el cuerpo y el pelo, y lavar la zona pero debe evitar el agua caliente y debe secarse a toque no brucamente </li><li>No piscina, playa, spa, bañera, etc.</li><li>No ingerir comidas picantes o excitantes durante las dos semanas posteriores al tratamiento.</li><li>Hidratarse bien, comer alimentos saludables </li><li>evitar beber alcohol.</li><li>Evitar el calor excesivo en la zona durante el proceso de curación.</li><li>Evitar ejercicios fuertes durante una semana.</li><li>Evitar irritantes ambientales durante el proceso de curación, como por ejemplo polvo, suciedad, aerosoles o productos de limpieza.</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento </li><li>hinchazón </li><li>presencia de un color rosado en la zona que ha sido expuesta al láser</li><li>sensación de quemazón </li><li>pequeñas costras </li></ul>
<p><strong>CON PEELING</strong></p>
<p>El peeling químico es un tratamiento seguro que ayuda eliminando la primara capa de manera controlada disminuyendo las manchas o pigmentos en la piel. </p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con zona íntima oscura o pigmentada</li><li>Pacientes con manchas en rodillas, codos, axilar o entrepierna</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No tener aplicado ningún tipo de crema en la zona a tratar el día de la sesión</li><li>Avisar de cualquier medicamento que este tomando para verificar su fotosensibilidad</li><li>No broncearse por lo menos 4 semanas antes del tratamiento </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Antecedentes de cáncer </li><li>hipersensibilidad</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar y urticaria </li><li>Embarazo o lactancia</li><li>Tratamientos con isotetrinoina (hasta 6 meses después de la ultima toma) </li><li>Medicamento que generen fotosensibilidad </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de protector solar cada 2 horas salga o no de casa </li><li>No exponer la zona tratada al sol durante 10 días</li><li>No piscinas, turcos, sauna o jacuzzi </li><li>Suspender cremas por 5 días </li><li>No usar ningún tipo de cremas que no sean recomendadas por la doctora </li><li>En caso de descamación lavar y secar a toques no bruscamente</li><li>No rascarse la zona tratada </li><li>No rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones mientras esta esté irritada </li><li>No broncearse</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Piel tirante </li><li>Enrojecimiento </li><li>Picazón</li><li>Descamación </li><li>Irritación </li><li>Reacciones alérgicas</li></ul>', 1, 0, 1, 0, 1, 470, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Intimate Area Depigmentation', NULL, 'Intimate area depigmentation in aesthetic medicine is a non-invasive treatment that aims to lighten the skin tone in areas such as the vulva, groin, perianal area or pubis, improving its appearance and evenness…', '<p>Intimate area depigmentation in aesthetic medicine is a non-invasive treatment that aims to lighten the skin tone in areas such as the vulva, groin, perianal area or pubis, improving its appearance and color uniformity.</p>', '<p><strong>WITH CO2 LASER </strong></p>
<p>Laser light is applied to the treatment area and converted into heat to improve water absorption, collagen and the pelvic floor, without damaging the surrounding tissue. It is a very effective, safe and comfortable procedure, without risks or complications, focused on improving patients'' quality of life. </p>
<p>Laser treatment also helps reshape and rejuvenate the appearance of the external genitalia, achieving greater uniformity and symmetry</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with pigmentation in intimate areas</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not take anti-inflammatories or muscle relaxants for 1 week before the session </li><li>Do not be menstruating at the time of the session </li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>4/10 with topical anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Active diseases (AIDS, tuberculosis, hepatitis).</li><li>Blood diseases, bleeding disorders and various bleeding tendencies (cerebral hemorrhage, gastric bleeding, uterine bleeding).</li><li>Severe heart disease (heart failure, myocardial infarction, congenital heart disease, recovery period after acute myocarditis, WPW syndrome, atrial fibrillation, ventricular fibrillation).</li><li>Neurological patients with severe mental illness (hysteria, schizophrenia, etc.).</li><li>Advanced cirrhosis, liver necrosis, kidney failure, respiratory failure or bronchiectasis.</li><li>Extreme physical weakness.</li><li>Menstrual period, if bleeding is very heavy.</li><li>Patients with hypotension, hypertension, hypoglycemia, anemia or thrombocytopenia.</li><li>Skin sensory disorders.</li><li>Severe allergies.</li><li>Infections.</li><li>Pregnancy and breastfeeding.</li><li>Cancer.</li><li>Blood clotting disorders.</li><li>Epilepsy</li><li>Fever.</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not take anti-inflammatories or muscle relaxants for 1 week after the session </li><li>It is recommended to wait at least 7 to 10 days before resuming sexual intercourse. This will depend on each patient''s recovery and on the medical recommendations given by the specialist.</li><li>Do not touch or rub the treated areas during the healing process.</li><li>Avoid contact with water during the first 24 hours. After 24 hours, the patient may shower and wash her hair and clean the area, but should avoid hot water and pat the area dry gently rather than rubbing </li><li>No pools, beaches, spas, bathtubs, etc.</li><li>Do not eat spicy or stimulating foods for two weeks after the treatment.</li><li>Stay well hydrated and eat healthy foods </li><li>Avoid drinking alcohol.</li><li>Avoid excessive heat in the area during the healing process.</li><li>Avoid strenuous exercise for one week.</li><li>Avoid environmental irritants during the healing process, such as dust, dirt, aerosols or cleaning products.</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness </li><li>Swelling </li><li>A pinkish color in the area exposed to the laser</li><li>Burning sensation </li><li>Small scabs </li></ul>
<p><strong>WITH CHEMICAL PEEL</strong></p>
<p>A chemical peel is a safe treatment that removes the outermost layer of the skin in a controlled way, reducing spots or pigmentation on the skin. </p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with a dark or pigmented intimate area</li><li>Patients with dark spots on the knees, elbows, underarms or inner thighs</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not apply any type of cream to the treatment area on the day of the session</li><li>Let us know about any medication you are taking so we can check whether it causes photosensitivity</li><li>Do not tan for at least 4 weeks before the treatment </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>History of cancer </li><li>Hypersensitivity</li><li>Patients with skin infections or skin conditions in the treatment area, and hives </li><li>Pregnancy or breastfeeding</li><li>Isotretinoin treatment (until 6 months after the last dose) </li><li>Medications that cause photosensitivity </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Apply sunscreen every 2 hours, whether or not you leave the house </li><li>Do not expose the treated area to the sun for 10 days</li><li>No pools, steam rooms, saunas or hot tubs </li><li>Stop using creams for 5 days </li><li>Do not use any creams that have not been recommended by the doctor </li><li>If peeling occurs, wash and pat dry gently without rubbing</li><li>Do not scratch the treated area </li><li>Do not shave or wax the area while it is irritated, to avoid pigmentation or scarring </li><li>Do not tan</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Tight skin </li><li>Redness </li><li>Itching</li><li>Peeling </li><li>Irritation </li><li>Allergic reactions</li></ul>', NULL, NULL),
(48, 6, 'laser-lipolisis-rionegro', 'Láser Lipólisis y Endolifting', NULL, 'La lipolisis Láser, también conocida como lipólisis asistida por láser o lipo láser, es un procedimiento cosmético mínimamente invasivo diseñado para eliminar depósitos de grasa localizados y mejorar el contorno…', '2025/01/POSQUIRURGICOS-RIONEGRO-683x1024.jpg', '<p>La lipolisis Láser, también conocida como lipólisis asistida por láser o lipo láser, es un procedimiento cosmético mínimamente invasivo diseñado para eliminar depósitos de grasa localizados y mejorar el contorno corporal. Utiliza energía láser para derretir la grasa antes de su eliminación, reafirmando y tensando la piel.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Está indicado para pacientes con áreas con depósitos de grasa localizada y expectativas realistas.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Consulta médica </li></ul>
<ul><li>No tomar medicamentos como antinflamatorios y anticogulantes</li></ul>
<ul><li>Asistir con la zona limpia </li></ul>
<ul><li>Evitar el consumo de sustancias nocivas y el alcohol </li></ul>
<p><strong>DURACIÓN:</strong> 2 horas </p>
<p><strong>DOLOR: </strong>5/10- Anestesia</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Problemas de coagulación de la sangre </li><li>Enfermedades crónicas graves</li><li>Infecciones activas</li><li>Embarazo y lactancia </li><li>Obesidad </li><li>Condiciones Psiquiátricas</li><li>Alergias los productos utilizados </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Uso de prendas de compresión</li><li>Reposo </li><li>Hidratación y cuidados de la piel </li><li>Control médico</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Edema</li><li>Enrojecimiento</li><li>Equimosis</li><li>Morados </li><li>Inflamación</li><li>Cambios en la sensibilidad</li></ul>', 1, 1, 1, 0, 1, 480, NULL, 'Explora los beneficios de la Láser Lipolisis en Rionegro y transforma tu cuerpo con esta técnica innovadora.', '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Laser Lipolysis and Endolifting', NULL, 'Laser lipolysis, also known as laser-assisted lipolysis or laser lipo, is a minimally invasive cosmetic procedure designed to remove localized fat deposits and improve body contour…', '<p>Laser lipolysis, also known as laser-assisted lipolysis or laser lipo, is a minimally invasive cosmetic procedure designed to remove localized fat deposits and improve body contour. It uses laser energy to melt fat before it is removed, firming and tightening the skin.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Indicated for patients with areas of localized fat deposits and realistic expectations.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Medical consultation </li></ul>
<ul><li>Do not take medications such as anti-inflammatories and anticoagulants</li></ul>
<ul><li>Arrive with the area clean </li></ul>
<ul><li>Avoid harmful substances and alcohol </li></ul>
<p><strong>DURATION:</strong> 2 hours </p>
<p><strong>PAIN: </strong>5/10 - Anesthesia</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Blood clotting problems </li><li>Severe chronic diseases</li><li>Active infections</li><li>Pregnancy and breastfeeding </li><li>Obesity </li><li>Psychiatric conditions</li><li>Allergies to the products used </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Wear compression garments</li><li>Rest </li><li>Hydration and skin care </li><li>Medical follow-up</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Edema</li><li>Redness</li><li>Ecchymosis</li><li>Bruising </li><li>Swelling</li><li>Changes in sensation</li></ul>', NULL, 'Discover the benefits of Laser Lipolysis in Rionegro and transform your body with this innovative technique.'),
(49, 6, 'laser-diodo-depilacion-alta-potencia', 'Láser Diodo: Depilación de Alta Potencia', NULL, 'Es un dispositivo de depilación láser de diodo diseñado para todas las clínicas que quiera ofrecer una solución eficaz, segura y rápida para el vello no deseado La alta potencia, la alta fluencia y el pulso…', '2025/01/LASER-DE-DIODO-DE-ALTA-POTENCIA-PARA-DEPILACION-RIONEGRO-1024x684.jpg', '<p>Es un dispositivo de depilación láser de diodo diseñado para todas las clínicas que quiera ofrecer una solución eficaz, segura y rápida para el vello no deseado</p>
<p>La alta potencia, la alta fluencia y el pulso ultracorto (USP) permiten realizar tratamientos adecuados para cada paciente durante todo el año. Elysion has sido diseñado para funcionar en todos los fototipos de piel y de pelo con la misma eficacia desde la primera hasta la última sesión.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes que desean disminuir los vellos en cualquier zona </li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No exponer la zona a tratar como mínimo 8 días antes de la sesión </li><li>Acudir a la sesión con ropa cómoda, ancha y que no exponga la zona a tratar, ropa interior blanca.</li></ul>
<ul><li>No acudir con accesorios metálicos </li></ul>
<ul><li>Evitar el uso de autobronceador o activadores de melanina o decoloración del bello 15 días antes de la sesión.</li></ul>
<ul><li>No omitir o alterar datos al exponer la historia clínica o antecedentes quirúrgicos, especialmente referidos a alergias o alguna enfermedad o riesgos personales.</li></ul>
<ul><li>Informar todo tipo de medicamentos que allá consumido 15 días de la sesión y los que tome con frecuencia </li></ul>
<ul><li>Informar cualquier tratamiento o principio activo al que se este sometiendo, en especial aquellos citados como reactivos de fotosensibilidad </li></ul>
<ul><li>No realizar cualquier tipo de exfoliación o peeling una semana antes de recibir el tratamiento </li><li>El día de la sesión acudir con la piel limpia, sin usos de cremas ni desodorante </li><li>Realizar un rasurado el mismo día de la sesión, pero no en seco </li><li>No utilizar maquillaje el dia de la sesión </li><li>No utilizar agua a temperaturas superiores a 34° o 36° durante antes y después de la sesión dependiendo del enrojecimiento de la zona </li><li>No realizar ejercicio físico 48 horas antes de la sesión </li><li>No bañarse en piscinas 48 horas antes de la sesión </li></ul>
<p><strong>DURACIÓN: </strong>20 minutos depende de la zona a tratar </p>
<p><strong>DOLOR: </strong>3/10</p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Pacientes que esten en tratamientos con láser de co2 </li></ul>
<ul><li>Pacientes en tratamientos de acne </li></ul>
<ul><li>Pacientes en tratamientos con peeling </li></ul>
<ul><li>Pacientes en tratamientos con dermoabrasión </li></ul>
<ul><li>Pacientes con enfermedades hormonales </li></ul>
<ul><li>Pacientes con implantes metálicos en la zona a tratar </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona a tratada como mínimo 8 días después de la sesión </li><li>Evitar completamente la exposición de las zonas tratadas al sol o a las radiaciones uva, durante un periodo de 4 semana (cámara de bronceo) </li></ul>
<ul><li>Informar todo tipo de medicamentos que consuma en el tiempo del tratamiento con el equipo</li><li>No realizar cualquier tipo de exfoliación o peeling una semana después de recibir el tratamiento </li><li>No hacer uso de técnicas de arranque durante el tiempo de tratamiento, como cera, electrolisis, pinzas, etc</li></ul>
<ul><li>No rasurar entre sesiones durante el tiempo del tratamiento, espeto el dia de la sesión </li><li>No utilizar agua a temperaturas superiores a 34° o 36° durante antes y después de la sesión dependiendo del enrojecimiento de la zona </li><li>No realizar ejercicio físico 48 horas después de la sesión </li><li>No bañarse en piscinas 48 horas después de la sesión</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento de la zona tratada </li></ul>
<ul><li>Leve brote </li></ul>
<ul><li>Hipopigmentación e hiperpigmentación</li></ul>', 1, 0, 1, 1, 1, 490, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Diode Laser: High-Power Hair Removal', NULL, 'A diode laser hair removal device designed for clinics that want to offer an effective, safe and fast solution for unwanted hair. Its high power, high fluence and ultra-short pulse…', '<p>This is a diode laser hair removal device designed for clinics that want to offer an effective, safe and fast solution for unwanted hair</p>
<p>Its high power, high fluence and ultra-short pulse (USP) make it possible to deliver treatments suited to each patient all year round. Elysion has been designed to work on all skin and hair phototypes with the same efficacy from the first session to the last.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to reduce hair in any area </li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not expose the treatment area to the sun for at least 8 days before the session </li><li>Come to the session in comfortable, loose clothing that does not expose the treatment area, and wear white underwear.</li></ul>
<ul><li>Do not wear metal accessories </li></ul>
<ul><li>Avoid self-tanners, melanin activators or hair bleaching for 15 days before the session.</li></ul>
<ul><li>Do not omit or alter any information when providing your medical or surgical history, especially regarding allergies, illnesses or personal risks.</li></ul>
<ul><li>Report all medications you have taken in the 15 days before the session and any you take regularly </li></ul>
<ul><li>Report any treatment or active ingredient you are using, especially those listed as photosensitizing </li></ul>
<ul><li>Do not have any type of exfoliation or peel during the week before the treatment </li><li>On the day of the session, arrive with clean skin, without creams or deodorant </li><li>Shave on the day of the session, but do not dry-shave </li><li>Do not wear makeup on the day of the session </li><li>Do not use water warmer than 34–36 °C before and after the session, depending on the redness of the area </li><li>Do not exercise for 48 hours before the session </li><li>Do not swim in pools for 48 hours before the session </li></ul>
<p><strong>DURATION: </strong>20 minutes, depending on the treatment area </p>
<p><strong>PAIN: </strong>3/10</p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Patients undergoing CO2 laser treatments </li></ul>
<ul><li>Patients undergoing acne treatments </li></ul>
<ul><li>Patients undergoing peel treatments </li></ul>
<ul><li>Patients undergoing dermabrasion treatments </li></ul>
<ul><li>Patients with hormonal disorders </li></ul>
<ul><li>Patients with metal implants in the treatment area </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for at least 8 days after the session </li><li>Completely avoid exposing the treated areas to the sun or to UVA radiation (tanning beds) for 4 weeks </li></ul>
<ul><li>Report any medications you take during the course of treatment</li><li>Do not have any type of exfoliation or peel during the week after the treatment </li><li>Do not use hair-pulling methods such as waxing, electrolysis or tweezing during the course of treatment</li></ul>
<ul><li>Do not shave between sessions during the course of treatment, except on the day of the session </li><li>Do not use water warmer than 34–36 °C before and after the session, depending on the redness of the area </li><li>Do not exercise for 48 hours after the session </li><li>Do not swim in pools for 48 hours after the session</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness of the treated area </li></ul>
<ul><li>Mild breakout </li></ul>
<ul><li>Hypopigmentation and hyperpigmentation</li></ul>', NULL, NULL),
(50, 6, 'tratamientos-con-laser-co2', 'Tratamientos con Láser CO2', NULL, 'El láser Co2 es un tipo de láser utilizado en tratamientos en estética que emite una longitud de onda especifica de luz. Nos permite realizar una variedad de tratamientos incluidos rejuvenecimiento facial, reducción…', '2025/01/TRATAMIENTOS-CON-LASER-DE-CO2-RIONEGRO-1024x683.jpg', '<p>El láser Co2 es un tipo de láser utilizado en tratamientos en estética que emite una longitud de onda especifica de luz. Nos permite realizar una variedad de tratamientos incluidos rejuvenecimiento facial, reducción de cicatrices y mejorar la textura de la piel.</p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>pacientes con arrugas</li><li>líneas finas</li><li>cicatrices </li><li>hiperpigmentación</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No utilizar productos irritantes</li><li>Evitar el consumo de medicamentos antiinflamatorios </li><li>No aplicar productos despigmentantes </li></ul>
<p><strong>DURACIÓN: </strong>30 minutos </p>
<p><strong>DOLOR: </strong>5/10- Anestesia </p>
<p><strong>CONTRAINDICACIONES</strong></p>
<ul><li>Enfermedades de la piel activas</li><li>Embarazo o lactancia </li><li>trastornos de coagulación </li><li>Piel muy oscura</li><li>Alergia al acero quirúrgico </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponerse al sol directo </li></ul>
<ul><li>No fuentes de calor </li></ul>
<ul><li>Aplicar el cicatrizante recomendado</li></ul>
<ul><li>No frotar la zona </li></ul>
<ul><li>No realizar ejercicio las primeras72 horas </li></ul>
<ul><li>Seguir recomendaciones médicas</li></ul>
<ul><li>Mantener la piel limpia <strong></p>
<p></strong></li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación</li><li>Enrojecimiento </li><li>Ardor</li><li>Descamación</li></ul>
<p><strong>LÁSER ERBIUM</strong><strong></p>
<p></strong></p>
<p>Este láser vaporiza las capas superficiales de la piel, estimulando la producción de colágeno y promoviendo una piel más joven y suave.</p>
<p><strong>INDICACIONES:</strong></p>
<ul><li>pacientes que desean rejuvenecer la piel</li></ul>
<ul><li>tratar cicatrices</li></ul>
<ul><li>eliminar pigmentaciones solares y retiro de lesiones benignas.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>No utilizar productos irritantes</li><li>Evitar el consumo de medicamentos antiinflamatorios </li><li>No aplicar productos despigmentantes </li></ul>
<p><strong>DURACIÓN: </strong>20 minutos</p>
<p><strong>DOLOR:</strong>3-10- Anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li><ul><li>Enfermedades cutáneas activas</li><li>Tendencia a cicatrizar queloide </li><li>Trastornos de coagulación</li><li>Embarazo y lactancia </li><li>Piel muy oscura</li></ul>
<ul><li>Historial de reacción adversa al láser </li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener la piel limpia e hidratada </li><li>Evitar la exposición al sol </li><li>No frotar la zona </li><li>Aplicar cicatrizante</li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Inflamación </li><li>Enrojecimiento </li><li>Costras</li><li>Descamación </li><li>Sequedad </li><li>Sensibilidad</li><li>Dolor </li><li>Hiperpigmentación o hipopigmentación </li><li>Cambios en la textura de la piel</li></ul>', 1, 0, 1, 0, 1, 500, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'CO2 Laser Treatments', NULL, 'The CO2 laser is a type of laser used in aesthetic treatments that emits a specific wavelength of light. It allows us to perform a variety of treatments, including facial rejuvenation, scar reduction…', '<p>The CO2 laser is a type of laser used in aesthetic treatments that emits a specific wavelength of light. It allows us to perform a variety of treatments, including facial rejuvenation, scar reduction and skin texture improvement.</p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with wrinkles</li><li>Fine lines</li><li>Scars </li><li>Hyperpigmentation</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not use irritating products</li><li>Avoid anti-inflammatory medications </li><li>Do not apply depigmenting products </li></ul>
<p><strong>DURATION: </strong>30 minutes </p>
<p><strong>PAIN: </strong>5/10 - Anesthesia </p>
<p><strong>CONTRAINDICATIONS</strong></p>
<ul><li>Active skin diseases</li><li>Pregnancy or breastfeeding </li><li>Clotting disorders </li><li>Very dark skin</li><li>Allergy to surgical steel </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Avoid direct sun exposure </li></ul>
<ul><li>Avoid heat sources </li></ul>
<ul><li>Apply the recommended healing ointment</li></ul>
<ul><li>Do not rub the area </li></ul>
<ul><li>Do not exercise for the first 72 hours </li></ul>
<ul><li>Follow medical recommendations</li></ul>
<ul><li>Keep the skin clean <strong></p>
<p></strong></li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling</li><li>Redness </li><li>Burning</li><li>Peeling</li></ul>
<p><strong>ERBIUM LASER</strong><strong></p>
<p></strong></p>
<p>This laser vaporizes the superficial layers of the skin, stimulating collagen production and promoting younger-looking, smoother skin.</p>
<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients who want to rejuvenate their skin</li></ul>
<ul><li>Scar treatment</li></ul>
<ul><li>Removal of sun-induced pigmentation and benign lesions.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Do not use irritating products</li><li>Avoid anti-inflammatory medications </li><li>Do not apply depigmenting products </li></ul>
<p><strong>DURATION: </strong>20 minutes</p>
<p><strong>PAIN:</strong> 3/10 - Anesthesia </p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li><ul><li>Active skin conditions</li><li>Tendency to form keloid scars </li><li>Clotting disorders</li><li>Pregnancy and breastfeeding </li><li>Very dark skin</li></ul>
<ul><li>History of adverse reaction to laser </li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Keep the skin clean and hydrated </li><li>Avoid sun exposure </li><li>Do not rub the area </li><li>Apply healing ointment</li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Swelling </li><li>Redness </li><li>Scabs</li><li>Peeling </li><li>Dryness </li><li>Sensitivity</li><li>Pain </li><li>Hyperpigmentation or hypopigmentation </li><li>Changes in skin texture</li></ul>', NULL, NULL),
(51, 6, 'armonizacion-facial-2', 'Láser ND YAG Q-Switched', 'Láser ND YAG', 'Se trata de un láser de neodimio con una longitud de onda de 1.064 nm y que impacta selectivamente en los vasos sanguíneos profundos de la dermis, calentándola para que estimule la formación de colágeno nuevo. La…', '2025/01/TRATAMIENTOS-CON-LASER-ND-YAG-Q-SWITCHED-RIONEGRO-683x1024.jpg', '<p>Se trata de un láser de neodimio con una longitud de onda de 1.064 nm y que impacta selectivamente en los vasos sanguíneos profundos de la dermis, calentándola para que estimule la formación de colágeno nuevo. La característica esencial de este dispositivo es que la duración del pulso de láser es de 0.3 ms (más corto que la mayoría de láseres vasculares de neodimio), por lo que es extraordinariamente seguro y cómodo de utilizar para el paciente. </p>', '<p><strong>INDICACIONES:</strong></p>
<ul><li>Pacientes con lesiones vascular</li><li>Eliminación de lesiones pigmentarias</li><li>Rejuvenecimiento cutáneo</li><li>Eliminación de tatuajes.</li></ul>
<p><strong>CUIDADOS PREVIOS:</strong></p>
<ul><li>Evitar maquillaje y productos irritantes </li><li>Afeitar la zona a tratar</li><li>No tener heridas abiertas </p>
<p></li></ul>
<p><strong>DURACIÓN: </strong>30 minutos</p>
<p><strong>DOLOR: </strong>5/10 – Anestesia </p>
<p><strong>CONTRAINDICACIONES:</strong></p>
<ul><li>Embarazo y lactancia </li><li>Infecciones activas </li><li>Enfermedades de la piel</li><li>Queloides</li><li>Enfermedades autoinmunes </li><li>Implantes metálicos</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>Mantener la piel limpia e hidratada </li><li>Evitar exposición al sol</li><li>No rascar ni frotar </li><li>Aplicar cicatrizante </li><li>No uso de piscinas, turcos, saunas o jacuzzi </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Enrojecimiento</li><li>Inflamación</li><li>Dolor </li><li>Cambios en la pigmentación </li><li>Formación de costras y o ampollas </li><li>Equimosis</li></ul>
<p><strong>LÁSER Q- SWITCHED</strong><br><strong><br></strong>Es un tipo de láser que emite pulsos de luz de alta energía en muy cortos períodos de tiempo. Esta técnica permite que el láser tenga suficiente energía para romper partículas pequeñas como pigmentos en la piel.</p>
<p><strong>INDICACIONES</strong></p>
<ul><li>eliminación de tatuajes</li><li>tratamiento de lesiones pigmentadas </li><li>rejuvenecimiento Cutáneo</li><li>tratamiento de cicatrices de acné </li><li>remoción de lesiones vasculares</li></ul>
<p><strong>CONTRAINDICACIONES: </strong></p>
<ul><li>Pacientes con marcapasos</li><li>Pacientes con infecciones cutáneas o enfermedades de la piel en el área a tratar.</li><li>Embarazo o lactancia </li><li>Piel bronceada</li></ul>
<p><strong>CUIDADOS POSTERIORES:</strong></p>
<ul><li>No exponer la zona tratada al sol durante 10 días </li><li>No piscinas, turcos, sauna o jacuzzi </li><li>Aplicar cicatrizante en la zona trata </li><li>No retirar la costra bruscamente dejar que caiga sola</li><li>Aplicar protector solar </li><li>No rascarse la zona tratada </li><li>No rasurar la zona di depilarse con será para evitar pigmentaciones o cicatrizaciones </li><li>No uso de maquillaje por 10 días </li></ul>
<p><strong>EFECTOS SECUNDARIOS:</strong></p>
<ul><li>Leve eritema (rojez)</li><li>Leve edema (Inflamación)</li><li>Ardor o picor en la zona </li><li>Aparición de costras </li><li>Hiperpigmentación por mal cuidado posterior</li></ul>', 0, 0, 1, 0, 1, 510, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'ND YAG Q-Switched Laser', 'ND YAG Laser', 'This is a neodymium laser with a wavelength of 1,064 nm that selectively targets the deep blood vessels of the dermis, heating it to stimulate new collagen formation. The…', '<p>This is a neodymium laser with a wavelength of 1,064 nm that selectively targets the deep blood vessels of the dermis, heating it to stimulate new collagen formation. The key feature of this device is its 0.3 ms laser pulse duration (shorter than most neodymium vascular lasers), which makes it exceptionally safe and comfortable for the patient. </p>', '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with vascular lesions</li><li>Removal of pigmented lesions</li><li>Skin rejuvenation</li><li>Tattoo removal.</li></ul>
<p><strong>BEFORE YOUR TREATMENT:</strong></p>
<ul><li>Avoid makeup and irritating products </li><li>Shave the treatment area</li><li>Do not have any open wounds </p>
<p></li></ul>
<p><strong>DURATION: </strong>30 minutes</p>
<p><strong>PAIN: </strong>5/10 – Anesthesia </p>
<p><strong>CONTRAINDICATIONS:</strong></p>
<ul><li>Pregnancy and breastfeeding </li><li>Active infections </li><li>Skin diseases</li><li>Keloids</li><li>Autoimmune diseases </li><li>Metal implants</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Keep the skin clean and hydrated </li><li>Avoid sun exposure</li><li>Do not scratch or rub </li><li>Apply healing ointment </li><li>No pools, steam rooms, saunas or hot tubs </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Redness</li><li>Swelling</li><li>Pain </li><li>Pigmentation changes </li><li>Scabs and/or blisters </li><li>Bruising</li></ul>
<p><strong>Q-SWITCHED LASER</strong><br><strong><br></strong>This is a type of laser that emits high-energy pulses of light in very short periods of time. This technique gives the laser enough energy to break up small particles such as pigments in the skin.</p>
<p><strong>INDICATIONS</strong></p>
<ul><li>Tattoo removal</li><li>Treatment of pigmented lesions </li><li>Skin rejuvenation</li><li>Acne scar treatment </li><li>Removal of vascular lesions</li></ul>
<p><strong>CONTRAINDICATIONS: </strong></p>
<ul><li>Patients with pacemakers</li><li>Patients with skin infections or skin conditions in the treatment area.</li><li>Pregnancy or breastfeeding </li><li>Tanned skin</li></ul>
<p><strong>AFTERCARE:</strong></p>
<ul><li>Do not expose the treated area to the sun for 10 days </li><li>No pools, steam rooms, saunas or hot tubs </li><li>Apply healing ointment to the treated area </li><li>Do not pick off the scab; let it fall off on its own</li><li>Apply sunscreen </li><li>Do not scratch the treated area </li><li>Do not shave or wax the area, to avoid pigmentation or scarring </li><li>Do not wear makeup for 10 days </li></ul>
<p><strong>SIDE EFFECTS:</strong></p>
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li><li>Scabbing </li><li>Hyperpigmentation due to improper aftercare</li></ul>', NULL, NULL),
(52, 6, 'luz-pulsada-intensa-ipl', 'Tratamientos con Luz Pulsada Intensa (IPL)', NULL, 'Escríbenos por WhatsApp y te contamos todo sobre este tratamiento.', '2025/01/TRATAMIENTOS-CON-LUZ-PULSADA-INTENSA-IPL-RIONEGRO-683x1024.jpg', NULL, NULL, 1, 1, 0, 0, 1, 520, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Intense Pulsed Light (IPL) Treatments', NULL, 'Message us on WhatsApp and we''ll tell you all about this treatment.', NULL, NULL, NULL, NULL),
(53, 6, 'retiro-de-tatuajes', 'Retiro de Tatuajes', NULL, 'Escríbenos por WhatsApp y te contamos todo sobre este tratamiento.', '2025/10/RETIRO-DE-TATUAJES-1-1024x683.jpg', NULL, NULL, 1, 1, 0, 0, 1, 530, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Tattoo Removal', NULL, 'Message us on WhatsApp and we''ll tell you all about this treatment.', NULL, NULL, NULL, NULL),
(54, 7, 'sueroterapia', 'Sueroterapia', NULL, 'Escríbenos por WhatsApp y te contamos todo sobre este tratamiento.', '2025/10/SUERO-TERAPIA--1024x683.jpg', NULL, NULL, 1, 1, 0, 0, 1, 540, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'IV Therapy', NULL, 'Message us on WhatsApp and we''ll tell you all about this treatment.', NULL, NULL, NULL, NULL),
(55, 7, 'tratamiento-metabolico', 'Tratamiento Metabólico', NULL, 'Escríbenos por WhatsApp y te contamos todo sobre este tratamiento.', '2025/10/TRATAMIENTOS-METABOLICOS-RIONEGRO-683x1024.jpg', NULL, NULL, 1, 1, 0, 0, 1, 550, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Metabolic Treatment', NULL, 'Message us on WhatsApp and we''ll tell you all about this treatment.', NULL, NULL, NULL, NULL),
(56, 7, 'terapia-neural', 'Terapia Neural', NULL, 'Escríbenos por WhatsApp y te contamos todo sobre este tratamiento.', NULL, NULL, NULL, 1, 1, 0, 0, 1, 560, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Neural Therapy', NULL, 'Message us on WhatsApp and we''ll tell you all about this treatment.', NULL, NULL, NULL, NULL);

-- Servicios nuevos (octubre 2026): INPURE, Liftera 2.0 y Lipo AI
INSERT INTO treatments (id, category_id, slug, title, card_title, excerpt, image, intro_html, body_html, for_women, for_men, has_page, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, title_en, card_title_en, excerpt_en, intro_html_en, body_html_en, seo_title_en, meta_description_en) VALUES
(57, 2, 'limpieza-facial-inpure', 'Limpieza Facial INPURE', NULL, 'Limpieza facial profesional con tecnología coreana que combina exfoliación, limpieza e hidratación en una sola sesión, para una piel que se siente más limpia y suave.', '2025/01/TRATAMIENTOS-DE-ACNE-RIONEGRO-683x1024.jpg', '<p>Cuando los puntos negros y la textura irregular persisten, una limpieza profesional puede complementar tu rutina de cuidado. <strong>INPURE permite combinar exfoliación, limpieza e hidratación en una misma sesión</strong>, con un protocolo adaptado a las necesidades de tu piel.</p>
<p>El objetivo es mejorar su aspecto y comodidad, sin recurrir a una limpieza agresiva. La valoración previa permite saber qué comedones pueden extraerse y qué cuidados necesitas para mantener los resultados.</p>', '<h3>Qué es INPURE</h3>
<p>INPURE es un <strong>equipo estético de uso profesional de GTG Medical, fabricante de Corea del Sur</strong>. Integra AquaPeel, agua hidrogenada y galvánica. El fabricante describe una exfoliación física mediante agua a presión y una función galvánica destinada a favorecer la permeación de productos compatibles. También incorpora un rodillo facial.</p>
<p>El protocolo de limpieza busca retirar células superficiales y exceso de sebo, y facilitar la extracción de comedones seleccionados. <strong>Los comedones son poros obstruidos</strong>: pueden ser abiertos, como los puntos negros, o cerrados, como los puntos blancos. El color oscuro de un punto negro no significa que la piel esté sucia.</p>
<h3>Qué función tiene la galvánica</h3>
<p>Es una función eléctrica que se utiliza junto con productos y parámetros específicos del equipo. Su finalidad en INPURE es complementar la aplicación de soluciones sobre la piel. <strong>No es la corriente la que extrae por sí sola los comedones</strong>; la limpieza depende del trabajo del aplicador, los productos y la técnica profesional.</p>
<h3>Beneficios que se pueden esperar</h3>
<ul><li>Ayuda a retirar residuos superficiales y a mejorar la <strong>sensación de limpieza</strong>.</li><li>Puede facilitar el manejo de <strong>puntos negros y otros comedones seleccionados</strong>.</li><li>Puede dejar una <strong>textura más suave y una apariencia más hidratada</strong>, según el protocolo.</li><li>Permite adaptar las etapas y los productos al estado de la piel.</li></ul>
<p>Los resultados varían. La limpieza no elimina permanentemente los poros ni sustituye el tratamiento médico del acné. Algunos comedones requieren extracción adicional por un profesional, y las lesiones profundas o inflamadas necesitan un manejo diferente.</p>
<h3>A quién va dirigido</h3>
<p>A hombres y mujeres con <strong>puntos negros, comedones superficiales o textura irregular</strong>. Puede valorarse en piel mixta o grasa y en piel deshidratada. La sensibilidad, la rosácea y la inflamación requieren ajustes o pueden hacer necesario posponer la sesión.</p>
<h3>Cómo se realiza la sesión</h3>
<p>Se revisa la piel y se eligen las soluciones. Se realiza la limpieza y exfoliación con el aplicador, y se evalúa si algún comedón necesita extracción adicional. La galvánica y la hidratación se incorporan cuando están indicadas. Se finaliza con recomendaciones para casa.</p>
<h3>Duración del procedimiento</h3>
<p>Cada sesión tiene una duración aproximada de <strong>una hora y media</strong> (90 minutos), incluyendo las etapas del protocolo de limpieza facial.</p>
<h3>Sesiones que se requieren</h3>
<p>La cantidad y la frecuencia <strong>se individualizan según la respuesta de la piel</strong>. El mantenimiento se define en el control. Si existe acné, el plan debe incluir su tratamiento para reducir nuevas lesiones.</p>
<h3>Indicaciones antes del procedimiento</h3>
<ul><li>Informa alergias, medicamentos, retinoides, ácidos exfoliantes y procedimientos recientes.</li><li>Comunica embarazo, lactancia, marcapasos u otros dispositivos implantados antes de utilizar la función galvánica. La doctora revisará las restricciones del equipo.</li><li>Avisa si tienes heridas, infección, herpes activo, irritación intensa o brotes inflamatorios en la zona.</li><li>No exprimas los comedones ni hagas exfoliaciones intensas antes de la cita. No suspendas medicamentos por tu cuenta.</li></ul>
<h3>Cuidados después del procedimiento</h3>
<ul><li>Usa una limpieza suave y una hidratante no comedogénica. Evita frotar o manipular las lesiones.</li><li>Aplica protector solar de amplio espectro con <strong>FPS 30 o superior</strong> y limita la exposición directa al sol.</li><li>Si hay sensibilidad, evita exfoliantes y productos irritantes; consulta cuándo reiniciar tus activos habituales.</li><li>Puede aparecer enrojecimiento o sensibilidad transitorios. Contacta a la clínica si hay dolor creciente, ampollas, inflamación importante o una reacción persistente.</li></ul>
<h3>Efectos secundarios</h3>
<ul><li>Hinchazón</li><li>Enrojecimiento</li><li>Hematomas</li><li>Ardor</li></ul>
<p><strong>DOLOR:</strong> 2/10</p>', 1, 1, 1, 0, 1, 245, 'Limpieza Facial INPURE en Rionegro', 'Limpieza facial INPURE en Rionegro: exfoliación, extracción de comedones e hidratación con tecnología coreana. Valoración con la Dra. Natalia Elejalde.', '2026-10-12 09:00:00', '2026-10-12 09:00:00', 'INPURE Facial Cleansing', NULL, 'Professional facial cleansing with Korean technology that combines exfoliation, cleansing and hydration in a single session, for skin that feels cleaner and smoother.', '<p>When blackheads and uneven texture persist, a professional cleansing can complement your skincare routine. <strong>INPURE combines exfoliation, cleansing and hydration in a single session</strong>, with a protocol adapted to your skin’s needs.</p>
<p>The goal is to improve its appearance and comfort without aggressive cleansing. A prior assessment shows which comedones can be extracted and what care you need to maintain the results.</p>', '<h3>What is INPURE</h3>
<p>INPURE is a <strong>professional aesthetic device by GTG Medical, a South Korean manufacturer</strong>. It combines AquaPeel, hydrogen water and galvanic technology. The manufacturer describes physical exfoliation with pressurized water and a galvanic function intended to enhance the penetration of compatible products. It also includes a facial roller.</p>
<p>The cleansing protocol aims to remove surface cells and excess sebum and to make it easier to extract selected comedones. <strong>Comedones are clogged pores</strong>: they can be open, like blackheads, or closed, like whiteheads. The dark color of a blackhead does not mean the skin is dirty.</p>
<h3>What the galvanic function does</h3>
<p>It is an electrical function used together with the device’s specific products and settings. In INPURE, its purpose is to complement the application of solutions on the skin. <strong>The current alone does not extract comedones</strong>; cleansing depends on the applicator, the products and the professional technique.</p>
<h3>Benefits you can expect</h3>
<ul><li>Helps remove surface residue and improves the <strong>feeling of cleanliness</strong>.</li><li>Can make it easier to manage <strong>blackheads and other selected comedones</strong>.</li><li>Can leave a <strong>smoother texture and a more hydrated appearance</strong>, depending on the protocol.</li><li>The steps and products can be adapted to the condition of your skin.</li></ul>
<p>Results vary. Cleansing does not permanently remove pores or replace medical treatment for acne. Some comedones need additional extraction by a professional, and deep or inflamed lesions need different management.</p>
<h3>Who it is for</h3>
<p>Men and women with <strong>blackheads, superficial comedones or uneven texture</strong>. It can be considered for combination or oily skin and for dehydrated skin. Sensitivity, rosacea and inflammation require adjustments or may make it necessary to postpone the session.</p>
<h3>How the session works</h3>
<p>The skin is assessed and the solutions are chosen. Cleansing and exfoliation are done with the applicator, and we check whether any comedone needs additional extraction. Galvanic treatment and hydration are added when indicated. The session ends with home-care recommendations.</p>
<h3>Duration of the procedure</h3>
<p>Each session lasts approximately <strong>one and a half hours</strong> (90 minutes), including all steps of the facial cleansing protocol.</p>
<h3>Number of sessions</h3>
<p>The number and frequency of sessions <strong>are individualized according to how your skin responds</strong>. Maintenance is defined at the follow-up visit. If you have acne, the plan should include its treatment to reduce new lesions.</p>
<h3>Before the procedure</h3>
<ul><li>Tell us about allergies, medications, retinoids, exfoliating acids and recent procedures.</li><li>Tell us if you are pregnant or breastfeeding, or if you have a pacemaker or other implanted device, before the galvanic function is used. The doctor will review the device’s restrictions.</li><li>Let us know if you have wounds, infection, active herpes, intense irritation or inflammatory breakouts in the area.</li><li>Do not squeeze comedones or do intense exfoliation before your appointment. Do not stop any medication on your own.</li></ul>
<h3>Aftercare</h3>
<ul><li>Use a gentle cleanser and a non-comedogenic moisturizer. Avoid rubbing or picking at lesions.</li><li>Apply broad-spectrum sunscreen with <strong>SPF 30 or higher</strong> and limit direct sun exposure.</li><li>If your skin feels sensitive, avoid exfoliants and irritating products; ask when to restart your usual actives.</li><li>Temporary redness or sensitivity may occur. Contact the clinic if you have increasing pain, blisters, significant inflammation or a persistent reaction.</li></ul>
<h3>Side effects</h3>
<ul><li>Swelling</li><li>Redness</li><li>Bruising</li><li>Burning sensation</li></ul>
<p><strong>PAIN:</strong> 2/10</p>', 'INPURE Facial Cleansing in Rionegro', 'INPURE facial cleansing in Rionegro, Colombia: exfoliation, blackhead extraction and hydration with Korean technology. Consultation with Dr. Natalia Elejalde.'),
(58, 1, 'liftera-2-hifu', 'Liftera 2.0 - HIFU', NULL, 'Una piel más firme sin cirugía: ultrasonido focalizado de alta intensidad (HIFU) para mejorar la flacidez leve a moderada del rostro y el cuello, sin incisiones.', '2025/01/LIFTING-FACIAL-NO-INVASIVO-RIONEGRO-683x1024.jpg', '<p>¿Notas que el contorno de tu rostro ha perdido definición o que la piel de tu cuello ya no se siente tan firme? <strong>Liftera 2.0 puede ser una opción para mejorar la flacidez sin incisiones</strong>, mediante ultrasonido focalizado que actúa en los tejidos de soporte de la piel.</p>
<p>Buscamos una mejoría progresiva que respete tus facciones, con un protocolo adaptado a tu anatomía y a tus objetivos. La valoración médica es el primer paso para saber si es el tratamiento adecuado para ti.</p>', '<h3>Qué es el procedimiento</h3>
<p>Liftera 2.0, modelo Liftera-A2 de ASTERASYS, es un dispositivo de <strong>ultrasonido focalizado de alta intensidad o HIFU</strong>. Concentra energía en puntos a distintas profundidades para producir calor controlado y favorecer la contracción y remodelación del colágeno. Su objetivo es mejorar la firmeza y el contorno, principalmente en rostro y cuello.</p>
<p>Combina <strong>aplicadores de línea y de pluma</strong>, con profundidades de 1,5, 3 y 4,5 mm. La doctora selecciona el aplicador y los parámetros según la zona y el espesor de los tejidos. Su tecnología de tratamiento por difusión térmica, TDT, está diseñada para dirigir la energía a los planos seleccionados sin necesidad de cortar la piel.</p>
<h3>Beneficios que se pueden esperar</h3>
<ul><li>Ayuda a mejorar la <strong>flacidez leve a moderada</strong> y la firmeza de la piel.</li><li>Favorece la <strong>remodelación y formación de colágeno</strong> en los tejidos tratados.</li><li>Puede mejorar la <strong>definición del contorno facial y del cuello</strong>.</li><li>Actúa a profundidades seleccionadas, con una técnica diseñada para preservar la superficie de la piel.</li><li>No requiere incisiones; en muchos casos permite retomar las actividades habituales pronto.</li></ul>
<p>Los resultados varían y se desarrollan durante las semanas y meses posteriores. No sustituye un lifting quirúrgico cuando existe flacidez importante ni garantiza un resultado determinado.</p>
<h3>A quién va dirigido</h3>
<p>A <strong>hombres y mujeres con flacidez leve a moderada</strong> que desean mejorar la firmeza del rostro o del cuello sin cirugía. La valoración médica permite distinguir flacidez de piel, pérdida de volumen y exceso de grasa, ya que cada problema puede requerir un manejo diferente.</p>
<p>El tratamiento de <strong>escote o zonas corporales</strong> debe valorarse por separado, según los aplicadores disponibles, las instrucciones de uso y el protocolo médico.</p>
<h3>Duración del procedimiento</h3>
<p>La duración <strong>depende del protocolo</strong>, de las zonas tratadas y de la cantidad de energía y disparos definidos para cada paciente. El equipo de la clínica te informará el tiempo estimado al programar tu sesión.</p>
<h3>Sesiones que se requieren</h3>
<p>En nuestra clínica se puede plantear un plan de <strong>dos a tres sesiones anuales</strong>, según la valoración médica y la respuesta de cada paciente. El número de sesiones y los intervalos se individualizan; esta frecuencia no es una necesidad universal para todas las personas.</p>
<h3>Indicaciones previas al tratamiento</h3>
<ul><li>Asiste a la valoración médica e informa tus enfermedades, alergias y medicamentos. No suspendas tratamientos por tu cuenta.</li><li>Informa si estás embarazada o en lactancia, si tienes implantes o dispositivos médicos, o si presentas heridas, infección o inflamación en la zona.</li><li>Comunica si tienes rellenos, hilos tensores o cirugías previas, y cuándo te realizaron láser, toxina botulínica u otros procedimientos en la zona.</li><li>Acude con la piel limpia. La clínica indicará si necesitas alguna preparación adicional o medidas para controlar las molestias.</li></ul>
<h3>Indicaciones después del procedimiento</h3>
<ul><li>Mantén una limpieza suave, hidratación y fotoprotección diaria de amplio espectro con FPS 30 o superior.</li><li>Mientras exista sensibilidad o enrojecimiento, evita fricción intensa, exfoliantes y calor que aumente las molestias.</li><li>No realices masajes intensos ni otros procedimientos en la zona sin autorización médica. Usa solo medicamentos aprobados por la doctora.</li><li>Asiste a los controles para evaluar tu evolución. Puede haber enrojecimiento, inflamación o sensibilidad transitorios.</li><li>Consulta si aparecen dolor intenso o creciente, ampollas, quemaduras, debilidad facial o cambios persistentes de sensibilidad.</li></ul>
<h3>Efectos secundarios</h3>
<ul><li>Hinchazón</li><li>Enrojecimiento</li></ul>
<p><strong>DOLOR:</strong> 4/10</p>', 1, 1, 1, 0, 1, 185, 'Liftera 2.0 HIFU en Rionegro: Firmeza sin Cirugía', 'Liftera 2.0 (HIFU) en Rionegro: ultrasonido focalizado para mejorar la flacidez y el contorno del rostro y el cuello sin cirugía. Valoración con la Dra. Natalia Elejalde.', '2026-10-12 09:00:00', '2026-10-12 09:00:00', 'Liftera 2.0 - HIFU', NULL, 'Firmer skin without surgery: high-intensity focused ultrasound (HIFU) to improve mild to moderate laxity of the face and neck, without incisions.', '<p>Have you noticed that your facial contour has lost definition or that the skin on your neck no longer feels as firm? <strong>Liftera 2.0 may be an option to improve laxity without incisions</strong>, using focused ultrasound that acts on the skin’s supporting tissues.</p>
<p>We aim for a gradual improvement that respects your features, with a protocol adapted to your anatomy and goals. A medical assessment is the first step to know whether this treatment is right for you.</p>', '<h3>What the procedure is</h3>
<p>Liftera 2.0, model Liftera-A2 by ASTERASYS, is a <strong>high-intensity focused ultrasound (HIFU)</strong> device. It concentrates energy at points at different depths to produce controlled heat and promote collagen contraction and remodeling. Its goal is to improve firmness and contour, mainly on the face and neck.</p>
<p>It combines <strong>line and pen applicators</strong>, with depths of 1.5, 3 and 4.5 mm. The doctor selects the applicator and settings according to the area and tissue thickness. Its thermal diffusion treatment technology (TDT) is designed to direct energy to the selected layers without cutting the skin.</p>
<h3>Benefits you can expect</h3>
<ul><li>Helps improve <strong>mild to moderate laxity</strong> and skin firmness.</li><li>Promotes <strong>collagen remodeling and formation</strong> in the treated tissues.</li><li>Can improve the <strong>definition of the facial and neck contour</strong>.</li><li>Works at selected depths, with a technique designed to preserve the skin’s surface.</li><li>No incisions; in many cases you can return to your usual activities soon.</li></ul>
<p>Results vary and develop over the following weeks and months. It does not replace a surgical facelift when laxity is significant, and it does not guarantee a specific result.</p>
<h3>Who it is for</h3>
<p><strong>Men and women with mild to moderate laxity</strong> who want firmer skin on the face or neck without surgery. The medical assessment distinguishes skin laxity, volume loss and excess fat, since each problem may require a different approach.</p>
<p>Treatment of the <strong>décolletage or body areas</strong> must be assessed separately, according to the available applicators, the instructions for use and the medical protocol.</p>
<h3>Duration of the procedure</h3>
<p>The duration <strong>depends on the protocol</strong>, the areas treated and the amount of energy and shots defined for each patient. The clinic team will tell you the estimated time when scheduling your session.</p>
<h3>Number of sessions</h3>
<p>At our clinic, a plan of <strong>two to three sessions per year</strong> may be proposed, depending on the medical assessment and each patient’s response. The number of sessions and intervals are individualized; this frequency is not a universal requirement for everyone.</p>
<h3>Before the treatment</h3>
<ul><li>Attend the medical assessment and tell us about your illnesses, allergies and medications. Do not stop any treatment on your own.</li><li>Tell us if you are pregnant or breastfeeding, if you have implants or medical devices, or if you have wounds, infection or inflammation in the area.</li><li>Let us know if you have fillers, threads or previous surgeries, and when you had laser, botulinum toxin or other procedures in the area.</li><li>Come with clean skin. The clinic will tell you if you need any additional preparation or measures to manage discomfort.</li></ul>
<h3>After the procedure</h3>
<ul><li>Keep up gentle cleansing, moisturizing and daily broad-spectrum sun protection with SPF 30 or higher.</li><li>While there is sensitivity or redness, avoid intense friction, exfoliants and heat that increase discomfort.</li><li>Do not have intense massages or other procedures in the area without medical approval. Use only medications approved by the doctor.</li><li>Attend your follow-up visits. Temporary redness, swelling or sensitivity may occur.</li><li>Contact us if you have intense or increasing pain, blisters, burns, facial weakness or persistent changes in sensation.</li></ul>
<h3>Side effects</h3>
<ul><li>Swelling</li><li>Redness</li></ul>
<p><strong>PAIN:</strong> 4/10</p>', 'Liftera 2.0 HIFU in Rionegro: Firmer Skin Without Surgery', 'Liftera 2.0 (HIFU) in Rionegro, Colombia: focused ultrasound to improve laxity and contour of the face and neck without surgery. Consultation with Dr. Natalia Elejalde.'),
(59, 6, 'lipo-ai-laserlipolisis', 'Lipo AI - Laserlipólisis', NULL, 'Laserlipólisis con láser Nd:YAG de 1444 nm, un procedimiento mínimamente invasivo para reducir la grasa localizada y mejorar el contorno facial y corporal.', '2025/01/TRATAMIENTOS-PARA-REDUCCION-Y-MOLDEAMIENTO-CORPORAL-RIONEGRO-2-1024x683.jpg', '<p>Lipo AI es un dispositivo médico de <strong>láser Nd:YAG de 1444 nm</strong> utilizado para la laserlipólisis, un procedimiento mínimamente invasivo que busca reducir depósitos de grasa localizada y mejorar el contorno facial o corporal. [1]</p>
<p>Mediante un pequeño punto de ingreso en la piel, se introduce una fibra óptica en el tejido graso subcutáneo. La fibra transmite energía láser que genera calor y daña las células grasas, llamadas <strong>adipocitos</strong>, favoreciendo la reducción del tejido adiposo tratado. La técnica puede acompañarse de extracción de grasa, según el caso y el plan médico. [1, 2]</p>', '<p>El calentamiento controlado también puede favorecer la retracción de los tejidos y la remodelación del colágeno, contribuyendo a mejorar la firmeza de la piel. La respuesta depende del grado de flacidez, la zona y la técnica; no se garantiza un resultado idéntico en todas las personas. [1, 2]</p>
<p>En nuestra clínica se realiza con <strong>anestesia local o tumescente</strong>, sin sedación en el protocolo habitual. El paciente permanece despierto y puede conversar con la doctora. La anestesia busca controlar el dolor, aunque pueden presentarse molestias durante su aplicación o después del procedimiento.</p>
<h3>En quién está indicado</h3>
<ul><li>Personas con <strong>grasa localizada</strong> que desean mejorar el contorno corporal, previa valoración médica. [1]</li><li>Personas con <strong>flacidez leve a moderada</strong>, cuando la doctora considera que la retracción de los tejidos puede aportar una mejoría. [1, 2]</li><li>Personas que buscan <strong>definición del marco facial</strong>, especialmente cuando existen depósitos de grasa en papada o en el contorno mandibular. [1, 2]</li><li>Personas con <strong>bromhidrosis axilar</strong>, es decir, mal olor persistente de las axilas, en casos seleccionados. El láser se utiliza para actuar sobre las glándulas apocrinas relacionadas con el olor. [3]</li><li>En casos seleccionados de <strong>hiperhidrosis axilar</strong>, o sudoración excesiva en las axilas, puede valorarse esta opción. Algunos estudios describen reducción de la zona de sudoración; su evidencia es más limitada que la disponible para el mal olor axilar. [4]</li></ul>
<h3>Zonas que pueden valorarse</h3>
<p>Papada, mejillas y contorno mandibular; espalda, incluida la región cervical posterior; pliegues delanteros del brasier y región axilar; abdomen, laterales, caderas, glúteos y cara interna y externa de los muslos. La viabilidad de cada zona depende de su anatomía, del diagnóstico y de la valoración médica; no todas cuentan con el mismo nivel de evidencia.</p>
<h3>Duración del procedimiento</h3>
<p>Cada sesión tiene una duración aproximada de <strong>dos a tres horas</strong>, incluyendo la preparación de la zona, la aplicación de anestesia local o tumescente y el tratamiento con láser.</p>
<p>Según la valoración médica y el protocolo de nuestra clínica, se pueden tratar <strong>hasta dos zonas por sesión</strong>.</p>
<h3>Efectos secundarios</h3>
<ul><li>Hinchazón</li><li>Enrojecimiento</li><li>Hematomas</li><li>Ardor</li><li>Quemadura</li><li>Cicatriz pigmentada</li></ul>
<p><strong>DOLOR:</strong> 4/10</p>
<h3>Recomendaciones previas al tratamiento</h3>
<ul><li>Debe realizarse una <strong>ecografía abdominal</strong> para descartar hernias o alteraciones del tejido graso subcutáneo.</li><li>Debe presentarse <strong>en ayunas</strong>, según las indicaciones proporcionadas por el equipo médico.</li><li>Si el tratamiento se realizará en el abdomen, debe adquirir la <strong>faja antes del procedimiento</strong>.</li><li>Debe informar a la doctora si está tomando algún medicamento o si ha iniciado recientemente algún tratamiento farmacológico.</li></ul>
<h3>Masajes posteriores al tratamiento</h3>
<p>Después del tratamiento, se recomienda realizar <strong>10 masajes durante 10 días consecutivos</strong>, es decir, un masaje diario. Estos masajes están indicados para ayudar a disminuir la inflamación, favorecer la recuperación y acompañar adecuadamente el proceso posterior al procedimiento.</p>
<p>La cantidad, la frecuencia y el tipo de masaje deberán seguir las recomendaciones del equipo médico y de la clínica, de acuerdo con la evolución de cada paciente.</p>
<h3>Cuidados posteriores al tratamiento</h3>
<ul><li>No debe exponerse al sol durante <strong>un mes</strong>, debido al riesgo de pigmentación en los puntos de ingreso.</li><li>No debe ingresar a piscinas durante las <strong>primeras dos semanas</strong>, debido al riesgo de infección.</li><li>Debe utilizar la faja según las indicaciones de la doctora.</li><li>Debe tomar únicamente los medicamentos ordenados por la doctora.</li><li>No debe tomar ningún otro medicamento que no haya sido previamente ordenado o revisado por la doctora.</li><li>No debe seguir instrucciones distintas de las proporcionadas por el cuerpo asistencial o el equipo médico. Ante cualquier duda, debe consultar directamente con la clínica o con la doctora tratante.</li></ul>
<h3>Alcance de la evidencia científica</h3>
<p><strong>Celulitis:</strong> hay estudios favorables con láser de 1440 nm y una fibra lateral diseñada para tratar los tabiques fibrosos. Estos resultados no pueden trasladarse automáticamente a Lipo AI de 1444 nm. Su uso para celulitis requiere valorar la técnica concreta y explicar la incertidumbre de los resultados. [5]</p>
<p><strong>Estrías antiguas y linfedema:</strong> la evidencia clínica específica es insuficiente para presentar Lipo AI de 1444 nm como tratamiento establecido de estas condiciones. Se requiere una valoración independiente y no debe prometerse su resolución mediante laserlipólisis.</p>
<p>Los estudios de contorno facial y corporal y de bromhidrosis ofrecen resultados favorables, pero predominan series pequeñas o sin grupo control. Algunos autores tienen vínculos con el fabricante. La evidencia permite hablar de posibles beneficios, no de resultados garantizados. [1, 3, 4]</p>
<p>La duración, el máximo de dos zonas, la ecografía, el ayuno, la faja, los diez masajes y los periodos de restricción de sol y piscina descritos corresponden al <strong>protocolo de nuestra clínica</strong>. No se presentan como requisitos universales demostrados por los estudios citados.</p>
<h3>Recuperación y señales para consultar</h3>
<p>Pueden aparecer inflamación, moretones, sensibilidad o dolor transitorio. Como procedimiento invasivo, también existen riesgos de quemaduras, infección, cambios de sensibilidad e irregularidades del contorno. [1, 4]</p>
<p>Contacte a la clínica si presenta dolor que aumenta, fiebre, enrojecimiento progresivo, secreción, ampollas o cambios marcados de color de la piel. Si tiene dificultad para respirar, dolor en el pecho o desmayo, acuda inmediatamente a urgencias.</p>
<h3>Referencias científicas</h3>
<p>[1] Piccolo D et al. Facial and body contouring with 1444 nm Nd:YAG laser-assisted lipolysis: Clinical evidence. Skin Research and Technology. 2023;29:e13400. Estudio de 132 pacientes, con evaluación a cuatro meses. <a href="https://doi.org/10.1111/srt.13400" target="_blank" rel="noopener">doi.org/10.1111/srt.13400</a></p>
<p>[2] Jung YC. Preliminary experience in facial and body contouring with 1444 nm micropulsed Nd:YAG laser-assisted lipolysis: A review of 24 cases. Laser Therapy. 2011;20:39-46. <a href="https://doi.org/10.5978/islsm.20.39" target="_blank" rel="noopener">doi.org/10.5978/islsm.20.39</a></p>
<p>[3] Piccolo D et al. Minimally invasive 1,444-nm Nd:YAG laser treatment for axillary bromhidrosis. Frontiers in Medicine. 2023;10:1034122. Serie de 24 pacientes con seguimiento de seis meses. <a href="https://doi.org/10.3389/fmed.2023.1034122" target="_blank" rel="noopener">doi.org/10.3389/fmed.2023.1034122</a></p>
<p>[4] Jeong JH et al. Treatment of axillary osmidrosis using a laser with a 1,444-nm wavelength. Dermatologic Surgery. 2014;40:851-857. Serie de 18 pacientes. <a href="https://doi.org/10.1111/dsu.0000000000000027" target="_blank" rel="noopener">doi.org/10.1111/dsu.0000000000000027</a></p>
<p>[5] Sasaki GH. Single treatment of grades II and III cellulite using a minimally invasive 1,440-nm pulsed Nd:YAG laser and side-firing fiber. Aesthetic Plastic Surgery. 2013;37:1073-1089. <a href="https://doi.org/10.1007/s00266-013-0219-9" target="_blank" rel="noopener">doi.org/10.1007/s00266-013-0219-9</a></p>', 1, 1, 1, 0, 1, 485, 'Lipo AI: Laserlipólisis en Rionegro', 'Lipo AI en Rionegro: laserlipólisis con láser Nd:YAG de 1444 nm para reducir grasa localizada y mejorar el contorno facial y corporal, con anestesia local.', '2026-10-12 09:00:00', '2026-10-12 09:00:00', 'Lipo AI - Laser Lipolysis', NULL, 'Laser lipolysis with a 1444 nm Nd:YAG laser, a minimally invasive procedure to reduce localized fat and improve facial and body contour.', '<p>Lipo AI is a medical device with a <strong>1444 nm Nd:YAG laser</strong> used for laser lipolysis, a minimally invasive procedure that aims to reduce localized fat deposits and improve facial or body contour. [1]</p>
<p>Through a small entry point in the skin, an optical fiber is inserted into the subcutaneous fat tissue. The fiber delivers laser energy that generates heat and damages fat cells, called <strong>adipocytes</strong>, helping reduce the treated fat tissue. The technique may be combined with fat extraction, depending on the case and the medical plan. [1, 2]</p>', '<p>Controlled heating can also promote tissue retraction and collagen remodeling, helping improve skin firmness. The response depends on the degree of laxity, the area and the technique; an identical result is not guaranteed for everyone. [1, 2]</p>
<p>At our clinic it is performed under <strong>local or tumescent anesthesia</strong>, without sedation in the usual protocol. The patient stays awake and can talk with the doctor. The anesthesia aims to control pain, although some discomfort may occur during its application or after the procedure.</p>
<h3>Who it is for</h3>
<ul><li>People with <strong>localized fat</strong> who want to improve their body contour, after a medical assessment. [1]</li><li>People with <strong>mild to moderate laxity</strong>, when the doctor considers that tissue retraction may bring an improvement. [1, 2]</li><li>People seeking <strong>a more defined facial frame</strong>, especially when there are fat deposits under the chin or along the jawline. [1, 2]</li><li>People with <strong>axillary bromhidrosis</strong> (persistent underarm odor), in selected cases. The laser acts on the apocrine glands related to odor. [3]</li><li>In selected cases of <strong>axillary hyperhidrosis</strong> (excessive underarm sweating), this option may be considered. Some studies describe a reduction in the sweating area; the evidence is more limited than for underarm odor. [4]</li></ul>
<h3>Areas that can be assessed</h3>
<p>Double chin, cheeks and jawline; back, including the back of the neck; front bra folds and underarm area; abdomen, flanks, hips, buttocks and inner and outer thighs. Whether each area is suitable depends on its anatomy, the diagnosis and the medical assessment; not all areas have the same level of evidence.</p>
<h3>Duration of the procedure</h3>
<p>Each session lasts approximately <strong>two to three hours</strong>, including preparing the area, applying local or tumescent anesthesia and the laser treatment.</p>
<p>Depending on the medical assessment and our clinic’s protocol, <strong>up to two areas per session</strong> can be treated.</p>
<h3>Side effects</h3>
<ul><li>Swelling</li><li>Redness</li><li>Bruising</li><li>Burning sensation</li><li>Burn</li><li>Pigmented scar</li></ul>
<p><strong>PAIN:</strong> 4/10</p>
<h3>Before the treatment</h3>
<ul><li>An <strong>abdominal ultrasound</strong> is required to rule out hernias or changes in the subcutaneous fat tissue.</li><li>You must come <strong>fasting</strong>, following the instructions given by the medical team.</li><li>If the abdomen will be treated, you must buy the <strong>compression garment before the procedure</strong>.</li><li>Tell the doctor if you are taking any medication or have recently started any drug treatment.</li></ul>
<h3>Massages after the treatment</h3>
<p>After the treatment, <strong>10 massages over 10 consecutive days</strong> (one massage a day) are recommended. These massages help reduce swelling, support recovery and properly accompany the post-procedure process.</p>
<p>The number, frequency and type of massage should follow the recommendations of the medical team and the clinic, according to each patient’s progress.</p>
<h3>Aftercare</h3>
<ul><li>Avoid sun exposure for <strong>one month</strong>, due to the risk of pigmentation at the entry points.</li><li>Do not go into swimming pools for the <strong>first two weeks</strong>, due to the risk of infection.</li><li>Wear the compression garment as instructed by the doctor.</li><li>Take only the medications prescribed by the doctor.</li><li>Do not take any other medication that has not been prescribed or reviewed by the doctor.</li><li>Do not follow instructions other than those given by the care team or the medical team. If you have any questions, contact the clinic or your treating doctor directly.</li></ul>
<h3>Scope of the scientific evidence</h3>
<p><strong>Cellulite:</strong> there are favorable studies with a 1440 nm laser and a side-firing fiber designed to treat fibrous septa. These results cannot automatically be applied to the 1444 nm Lipo AI. Its use for cellulite requires assessing the specific technique and explaining the uncertainty of the results. [5]</p>
<p><strong>Old stretch marks and lymphedema:</strong> the specific clinical evidence is insufficient to present the 1444 nm Lipo AI as an established treatment for these conditions. An independent assessment is required, and their resolution through laser lipolysis should not be promised.</p>
<p>Studies on facial and body contouring and on bromhidrosis show favorable results, but most are small series or lack a control group. Some authors have ties to the manufacturer. The evidence supports possible benefits, not guaranteed results. [1, 3, 4]</p>
<p>The duration, the maximum of two areas, the ultrasound, fasting, the compression garment, the ten massages and the sun and pool restrictions described are part of <strong>our clinic’s protocol</strong>. They are not presented as universal requirements proven by the cited studies.</p>
<h3>Recovery and warning signs</h3>
<p>Swelling, bruising, sensitivity or temporary pain may occur. As an invasive procedure, there are also risks of burns, infection, changes in sensation and contour irregularities. [1, 4]</p>
<p>Contact the clinic if you have increasing pain, fever, spreading redness, discharge, blisters or marked changes in skin color. If you have difficulty breathing, chest pain or fainting, go to the emergency room immediately.</p>
<h3>Scientific references</h3>
<p>[1] Piccolo D et al. Facial and body contouring with 1444 nm Nd:YAG laser-assisted lipolysis: Clinical evidence. Skin Research and Technology. 2023;29:e13400. Study of 132 patients, evaluated at four months. <a href="https://doi.org/10.1111/srt.13400" target="_blank" rel="noopener">doi.org/10.1111/srt.13400</a></p>
<p>[2] Jung YC. Preliminary experience in facial and body contouring with 1444 nm micropulsed Nd:YAG laser-assisted lipolysis: A review of 24 cases. Laser Therapy. 2011;20:39-46. <a href="https://doi.org/10.5978/islsm.20.39" target="_blank" rel="noopener">doi.org/10.5978/islsm.20.39</a></p>
<p>[3] Piccolo D et al. Minimally invasive 1,444-nm Nd:YAG laser treatment for axillary bromhidrosis. Frontiers in Medicine. 2023;10:1034122. Series of 24 patients with six-month follow-up. <a href="https://doi.org/10.3389/fmed.2023.1034122" target="_blank" rel="noopener">doi.org/10.3389/fmed.2023.1034122</a></p>
<p>[4] Jeong JH et al. Treatment of axillary osmidrosis using a laser with a 1,444-nm wavelength. Dermatologic Surgery. 2014;40:851-857. Series of 18 patients. <a href="https://doi.org/10.1111/dsu.0000000000000027" target="_blank" rel="noopener">doi.org/10.1111/dsu.0000000000000027</a></p>
<p>[5] Sasaki GH. Single treatment of grades II and III cellulite using a minimally invasive 1,440-nm pulsed Nd:YAG laser and side-firing fiber. Aesthetic Plastic Surgery. 2013;37:1073-1089. <a href="https://doi.org/10.1007/s00266-013-0219-9" target="_blank" rel="noopener">doi.org/10.1007/s00266-013-0219-9</a></p>', 'Lipo AI: Laser Lipolysis in Rionegro', 'Lipo AI in Rionegro, Colombia: laser lipolysis with a 1444 nm Nd:YAG laser to reduce localized fat and improve facial and body contour, under local anesthesia.');

-- Blog: artículos iniciales sobre las tecnologías del consultorio
INSERT INTO blog_posts (treatment_id, slug, title, title_en, tag, tag_en, excerpt, excerpt_en, image, content_html, content_html_en, author, is_featured, is_active, published_at, seo_title, seo_title_en, meta_description, meta_description_en, created_at, updated_at) VALUES
((SELECT id FROM treatments WHERE slug = 'lipo-ai-laserlipolisis' LIMIT 1), 'lipo-ai-laserlipolisis-1444-nm', 'Lipo AI: así funciona la laserlipólisis de 1444 nm para la grasa localizada', 'Lipo AI: how 1444 nm laser lipolysis works for localized fat', 'Nueva tecnología', 'New technology', 'En nuestro consultorio en Rionegro realizamos laserlipólisis con Lipo AI, un láser Nd:YAG de 1444 nm para tratar la grasa localizada del rostro y del cuerpo de forma mínimamente invasiva. Te explicamos cómo funciona, en quién puede estar indicada y qué es razonable esperar.', 'At our clinic in Rionegro we perform laser lipolysis with Lipo AI, a 1444 nm Nd:YAG laser for treating localized fat on the face and body in a minimally invasive way. We explain how it works, who may be a candidate and what you can reasonably expect.', '2025/01/TRATAMIENTOS-PARA-REDUCCION-Y-MOLDEAMIENTO-CORPORAL-RIONEGRO-2-1024x683.jpg', '<p>La papada, el contorno mandibular, el abdomen o los laterales son zonas donde la grasa localizada puede restar definición al contorno. Para estos casos contamos con <strong>Lipo AI</strong>, un dispositivo médico de <strong>láser Nd:YAG de 1444 nm</strong> que se utiliza para la laserlipólisis: un procedimiento mínimamente invasivo que busca reducir depósitos de grasa localizada y mejorar el contorno facial o corporal.</p>
<h3>¿Qué es la laserlipólisis?</h3>
<p>A través de un pequeño punto de ingreso en la piel se introduce una fibra óptica en el tejido graso que está debajo de ella. La fibra transmite energía láser que genera calor y daña las células grasas, llamadas <strong>adipocitos</strong>, lo que favorece la reducción del tejido adiposo tratado. Según el caso y el plan médico, la técnica puede acompañarse de extracción de grasa.</p>
<h3>¿Por qué se llama «AI»?</h3>
<p>Lipo AI es un equipo de la empresa italiana <strong>DEKA</strong>, y «AI» se refiere a la <strong>inteligencia artificial</strong> de su modo de funcionamiento. Según el fabricante, un acelerómetro en la pieza de mano registra la velocidad y el movimiento con que se realiza el tratamiento, y la energía ya aplicada en cada zona, para ajustar la energía que emite el láser. También cuenta con una cánula con sensor de temperatura que interrumpe el láser cuando se alcanza el límite programado.</p>
<p>Son funciones descritas por el fabricante para controlar la dosis de energía; no hay estudios independientes que evalúen específicamente este modo, y no reemplazan el criterio médico.</p>
<h3>Más que reducir grasa: también busca firmeza</h3>
<p>El calentamiento controlado también puede favorecer la retracción de los tejidos y la remodelación del colágeno, lo que contribuye a mejorar la firmeza de la piel. La respuesta depende del grado de flacidez, de la zona y de la técnica, por eso no se garantiza un resultado idéntico en todas las personas.</p>
<h3>¿En quién puede estar indicada?</h3>
<ul><li>Personas con <strong>grasa localizada</strong> que desean mejorar su contorno corporal.</li><li>Personas con <strong>flacidez leve a moderada</strong>, cuando la doctora considera que la retracción de los tejidos puede aportar una mejoría.</li><li>Quienes buscan <strong>definir el marco facial</strong>, especialmente cuando hay grasa en la papada o en el contorno mandibular.</li><li>En casos seleccionados, personas con <strong>mal olor persistente de las axilas</strong> (bromhidrosis) o con <strong>sudoración excesiva en las axilas</strong> (hiperhidrosis). Para la sudoración, la evidencia es más limitada.</li></ul>
<p>Las zonas que pueden valorarse incluyen papada, mejillas y contorno mandibular; espalda; pliegues delanteros del brasier y axilas; abdomen, laterales, caderas, glúteos y muslos. La viabilidad de cada zona depende de tu anatomía, de tu diagnóstico y de la valoración médica.</p>
<h3>¿Cómo es el procedimiento?</h3>
<p>En nuestra clínica se realiza con <strong>anestesia local o tumescente</strong>, sin sedación en el protocolo habitual: permaneces despierto y puedes conversar con la doctora. Cada sesión dura aproximadamente <strong>de dos a tres horas</strong>, incluyendo la preparación de la zona, la anestesia y el láser, y se pueden tratar <strong>hasta dos zonas por sesión</strong>. El nivel de dolor estimado es de 4 sobre 10.</p>
<h3>Antes y después: lo que debes saber</h3>
<ul><li><strong>Antes:</strong> se realiza una ecografía abdominal para descartar hernias o alteraciones del tejido graso, debes presentarte en ayunas según las indicaciones del equipo médico y, si se trata el abdomen, adquirir la faja antes del procedimiento.</li><li><strong>Después:</strong> se recomiendan 10 masajes durante 10 días consecutivos para ayudar a disminuir la inflamación y acompañar la recuperación.</li><li>Durante <strong>un mes</strong> no debes exponerte al sol, por el riesgo de pigmentación en los puntos de ingreso, y durante las <strong>dos primeras semanas</strong> no debes entrar a piscinas.</li><li>Pueden aparecer hinchazón, enrojecimiento, moretones, ardor o sensibilidad transitorios.</li></ul>
<p>Como todo procedimiento invasivo, también tiene riesgos, como quemaduras, cicatrices pigmentadas, infección, cambios de sensibilidad o irregularidades del contorno. La doctora te los explica en detalle durante la valoración.</p>
<h3>Lo que dice la evidencia</h3>
<p>Los estudios sobre contorno facial y corporal con láser de 1444 nm, y sobre el mal olor axilar, muestran resultados favorables, aunque predominan series pequeñas o sin grupo control. Por eso hablamos de posibles beneficios y no de resultados garantizados. Para celulitis, estrías antiguas o linfedema, la evidencia específica de esta tecnología todavía es insuficiente o no puede trasladarse directamente. En la página del tratamiento encontrarás las referencias científicas completas.</p>', '<p>The double chin, the jawline, the abdomen or the flanks are areas where localized fat can blur your contour. For these cases we offer <strong>Lipo AI</strong>, a <strong>1444 nm Nd:YAG laser</strong> medical device used for laser lipolysis: a minimally invasive procedure that aims to reduce localized fat deposits and improve facial or body contour.</p>
<h3>What is laser lipolysis?</h3>
<p>Through a small entry point in the skin, an optical fiber is inserted into the fatty tissue underneath. The fiber delivers laser energy that generates heat and damages fat cells, called <strong>adipocytes</strong>, which promotes the reduction of the treated fatty tissue. Depending on the case and the medical plan, the technique may be combined with fat extraction.</p>
<h3>Why is it called «AI»?</h3>
<p>Lipo AI is a device made by the Italian company <strong>DEKA</strong>, and «AI» refers to the <strong>artificial intelligence</strong> in its operating mode. According to the manufacturer, an accelerometer in the handpiece records the speed and movement of the treatment and the energy already delivered to each area, in order to adjust the energy the laser emits. It also has a cannula with a temperature sensor that interrupts the laser when the preset limit is reached.</p>
<p>These are features described by the manufacturer to control the energy dose; there are no independent studies that specifically evaluate this mode, and they do not replace medical judgment.</p>
<h3>More than fat reduction: it also aims for firmness</h3>
<p>Controlled heating may also promote tissue tightening and collagen remodeling, helping to improve skin firmness. The response depends on the degree of laxity, the area and the technique, so an identical result is not guaranteed for everyone.</p>
<h3>Who may be a candidate?</h3>
<ul><li>People with <strong>localized fat</strong> who want to improve their body contour.</li><li>People with <strong>mild to moderate laxity</strong>, when the doctor considers that tissue tightening may bring an improvement.</li><li>Those looking to <strong>define the facial frame</strong>, especially when there is fat under the chin or along the jawline.</li><li>In selected cases, people with <strong>persistent underarm odor</strong> (bromhidrosis) or <strong>excessive underarm sweating</strong> (hyperhidrosis). For sweating, the evidence is more limited.</li></ul>
<p>Areas that can be assessed include the double chin, cheeks and jawline; the back; the front bra folds and underarms; the abdomen, flanks, hips, buttocks and thighs. Whether each area is suitable depends on your anatomy, your diagnosis and the medical assessment.</p>
<h3>What is the procedure like?</h3>
<p>At our clinic it is performed under <strong>local or tumescent anesthesia</strong>, without sedation in our usual protocol: you stay awake and can talk with the doctor. Each session takes approximately <strong>two to three hours</strong>, including preparing the area, the anesthesia and the laser, and <strong>up to two areas can be treated per session</strong>. The estimated pain level is 4 out of 10.</p>
<h3>Before and after: what you should know</h3>
<ul><li><strong>Before:</strong> an abdominal ultrasound is performed to rule out hernias or changes in the fatty tissue, you must come fasting as instructed by the medical team and, if the abdomen will be treated, buy the compression garment before the procedure.</li><li><strong>After:</strong> 10 massages over 10 consecutive days are recommended to help reduce swelling and support recovery.</li><li>For <strong>one month</strong> you should avoid sun exposure, due to the risk of pigmentation at the entry points, and for the <strong>first two weeks</strong> you should not go into swimming pools.</li><li>Temporary swelling, redness, bruising, burning or tenderness may occur.</li></ul>
<p>Like any invasive procedure, it also carries risks, such as burns, pigmented scars, infection, changes in sensation or contour irregularities. The doctor explains them in detail during your assessment.</p>
<h3>What the evidence says</h3>
<p>Studies on facial and body contouring with 1444 nm lasers, and on underarm odor, show favorable results, although most are small series or lack a control group. That is why we speak of possible benefits, not guaranteed results. For cellulite, old stretch marks or lymphedema, the specific evidence for this technology is still insufficient or cannot be applied directly. You will find the full scientific references on the treatment page.</p>', 'Dra. Natalia Elejalde', 1, 1, '2026-10-12 08:00:00', 'Lipo AI en Rionegro: laserlipólisis de 1444 nm', 'Lipo AI in Rionegro: 1444 nm laser lipolysis', 'Qué es Lipo AI, cómo funciona la laserlipólisis con láser Nd:YAG de 1444 nm, en quién puede estar indicada, cómo es la recuperación y qué dice la evidencia.', 'What Lipo AI is, how laser lipolysis with a 1444 nm Nd:YAG laser works, who may be a candidate, what recovery looks like and what the evidence says.', '2026-10-12 08:00:00', '2026-10-12 08:00:00'),
((SELECT id FROM treatments WHERE slug = 'liftera-2-hifu' LIMIT 1), 'liftera-2-hifu-rostro-firme-sin-cirugia', 'Liftera 2.0: ultrasonido focalizado (HIFU) para un rostro más firme sin cirugía', 'Liftera 2.0: focused ultrasound (HIFU) for a firmer face without surgery', 'Nueva tecnología', 'New technology', 'Cuando el contorno del rostro pierde definición o la piel del cuello se siente menos firme, Liftera 2.0 usa ultrasonido focalizado de alta intensidad para favorecer la remodelación del colágeno, sin incisiones. Te contamos cómo funciona y para quién es.', 'When your facial contour loses definition or the skin on your neck feels less firm, Liftera 2.0 uses high-intensity focused ultrasound to promote collagen remodeling, with no incisions. Here is how it works and who it is for.', '2025/01/LIFTING-FACIAL-NO-INVASIVO-RIONEGRO-683x1024.jpg', '<p>¿Notas que el contorno de tu rostro ha perdido definición o que la piel de tu cuello ya no se siente tan firme? Cuando la flacidez es leve a moderada, una opción sin incisiones es <strong>Liftera 2.0</strong>, un equipo de <strong>ultrasonido focalizado de alta intensidad</strong>, conocido como HIFU, que actúa en los tejidos de soporte de la piel.</p>
<h3>¿Qué es Liftera 2.0?</h3>
<p>Es el modelo Liftera-A2 del fabricante ASTERASYS. El equipo concentra energía en puntos a distintas profundidades para producir calor controlado y favorecer la contracción y remodelación del colágeno. Su objetivo es mejorar la firmeza y el contorno, principalmente en el rostro y el cuello.</p>
<h3>¿Qué la hace diferente?</h3>
<p>Liftera 2.0 combina <strong>aplicadores de línea y de pluma</strong>, con profundidades de 1,5, 3 y 4,5 mm. Así, la doctora selecciona el aplicador y los parámetros según la zona y el espesor de tus tejidos. Su tecnología de tratamiento por difusión térmica (TDT) está diseñada para dirigir la energía a los planos seleccionados sin necesidad de cortar la piel.</p>
<h3>¿Qué resultados puedes esperar?</h3>
<ul><li>Mejoría de la <strong>flacidez leve a moderada</strong> y de la firmeza de la piel.</li><li>Estímulo de la <strong>remodelación y formación de colágeno</strong> en los tejidos tratados.</li><li>Mejor <strong>definición del contorno facial y del cuello</strong>.</li><li>Sin incisiones: en muchos casos permite retomar las actividades habituales pronto.</li></ul>
<p>Los cambios son progresivos y se desarrollan durante las semanas y meses posteriores. Es importante saberlo desde el inicio: Liftera 2.0 no sustituye un lifting quirúrgico cuando existe flacidez importante, y no garantiza un resultado determinado.</p>
<h3>¿Es para mí?</h3>
<p>Está pensado para <strong>hombres y mujeres con flacidez leve a moderada</strong> que desean mejorar la firmeza del rostro o del cuello sin cirugía. En la valoración, la doctora distingue si se trata de flacidez de la piel, pérdida de volumen o exceso de grasa, porque cada caso puede requerir un manejo diferente. El tratamiento del escote o de zonas corporales se valora por separado.</p>
<h3>Sesiones y cuidados</h3>
<p>En nuestra clínica se puede plantear un plan de <strong>dos a tres sesiones al año</strong>, según la valoración médica y tu respuesta. La duración de cada sesión depende del protocolo y de las zonas tratadas, y el nivel de dolor estimado es de 4 sobre 10.</p>
<p>Después se recomienda limpieza suave, hidratación y protector solar de amplio espectro con FPS 30 o superior, y evitar masajes intensos u otros procedimientos en la zona sin autorización médica. Pueden aparecer enrojecimiento, inflamación o sensibilidad transitorios.</p>', '<p>Have you noticed that your facial contour has lost definition, or that the skin on your neck no longer feels as firm? When laxity is mild to moderate, an option without incisions is <strong>Liftera 2.0</strong>, a <strong>high-intensity focused ultrasound</strong> device, known as HIFU, that acts on the skin''s supporting tissues.</p>
<h3>What is Liftera 2.0?</h3>
<p>It is the Liftera-A2 model by the manufacturer ASTERASYS. The device concentrates energy at points at different depths to produce controlled heat and promote collagen contraction and remodeling. Its goal is to improve firmness and contour, mainly on the face and neck.</p>
<h3>What makes it different?</h3>
<p>Liftera 2.0 combines <strong>line and pen applicators</strong>, with depths of 1.5, 3 and 4.5 mm. This way, the doctor selects the applicator and settings according to the area and the thickness of your tissues. Its thermal diffusion treatment (TDT) technology is designed to direct energy to the selected layers without cutting the skin.</p>
<h3>What results can you expect?</h3>
<ul><li>Improvement of <strong>mild to moderate laxity</strong> and skin firmness.</li><li>Stimulation of <strong>collagen remodeling and formation</strong> in the treated tissues.</li><li>Better <strong>definition of the facial and neck contour</strong>.</li><li>No incisions: in many cases you can return to your usual activities soon.</li></ul>
<p>Changes are gradual and develop over the following weeks and months. It is important to know this from the start: Liftera 2.0 does not replace a surgical facelift when laxity is significant, and it does not guarantee a specific result.</p>
<h3>Is it for me?</h3>
<p>It is designed for <strong>men and women with mild to moderate laxity</strong> who want to improve the firmness of their face or neck without surgery. During the assessment, the doctor distinguishes between skin laxity, volume loss and excess fat, because each case may require a different approach. Treatment of the chest or body areas is assessed separately.</p>
<h3>Sessions and aftercare</h3>
<p>At our clinic, a plan of <strong>two to three sessions per year</strong> may be proposed, depending on the medical assessment and your response. The length of each session depends on the protocol and the areas treated, and the estimated pain level is 4 out of 10.</p>
<p>Afterwards, gentle cleansing, moisturizing and broad-spectrum sunscreen with SPF 30 or higher are recommended, as well as avoiding intense massage or other procedures in the area without medical approval. Temporary redness, swelling or tenderness may occur.</p>', 'Dra. Natalia Elejalde', 0, 1, '2026-10-12 07:55:00', 'Liftera 2.0 (HIFU) en Rionegro: firmeza sin cirugía', 'Liftera 2.0 (HIFU) in Rionegro: firmness without surgery', 'Cómo funciona Liftera 2.0, el ultrasonido focalizado de alta intensidad (HIFU) para la flacidez leve a moderada del rostro y el cuello, sin incisiones.', 'How Liftera 2.0 works: high-intensity focused ultrasound (HIFU) for mild to moderate laxity of the face and neck, with no incisions.', '2026-10-12 07:55:00', '2026-10-12 07:55:00'),
((SELECT id FROM treatments WHERE slug = 'limpieza-facial-inpure' LIMIT 1), 'inpure-limpieza-facial-tecnologia-coreana', 'INPURE: limpieza facial profesional con tecnología coreana', 'INPURE: professional facial cleansing with Korean technology', 'Nueva tecnología', 'New technology', 'Puntos negros, poros obstruidos y textura irregular: INPURE combina exfoliación con agua a presión, limpieza e hidratación en una sola sesión. Te explicamos qué hace, qué no hace y cómo cuidar tu piel después.', 'Blackheads, clogged pores and uneven texture: INPURE combines pressurized-water exfoliation, cleansing and hydration in a single session. We explain what it does, what it does not do and how to care for your skin afterwards.', '2025/01/TRATAMIENTOS-DE-ACNE-RIONEGRO-683x1024.jpg', '<p>Cuando los puntos negros y la textura irregular persisten a pesar de tu rutina en casa, una limpieza profesional puede complementar tu cuidado. Para eso contamos con <strong>INPURE</strong>, un equipo que permite combinar <strong>exfoliación, limpieza e hidratación en una misma sesión</strong>, con un protocolo adaptado a las necesidades de tu piel y sin recurrir a una limpieza agresiva.</p>
<h3>¿Qué es INPURE?</h3>
<p>Es un <strong>equipo estético de uso profesional de GTG Medical</strong>, fabricante de Corea del Sur. Integra AquaPeel, agua hidrogenada y galvánica. Según el fabricante, ofrece una exfoliación física mediante agua a presión y una función galvánica destinada a favorecer la permeación de productos compatibles. También incorpora un rodillo facial.</p>
<h3>Los puntos negros no son suciedad</h3>
<p>Los <strong>comedones son poros obstruidos</strong>: pueden ser abiertos, como los puntos negros, o cerrados, como los puntos blancos. El color oscuro de un punto negro no significa que la piel esté sucia. El protocolo de INPURE busca retirar células superficiales y exceso de sebo, y facilitar la extracción de comedones seleccionados.</p>
<h3>Un mito: la corriente no «saca» los puntos negros</h3>
<p>La galvánica es una función eléctrica que se utiliza junto con productos y parámetros específicos del equipo, para complementar la aplicación de soluciones sobre la piel. <strong>No es la corriente la que extrae por sí sola los comedones</strong>: la limpieza depende del trabajo del aplicador, de los productos y de la técnica profesional.</p>
<h3>¿Qué beneficios puedes esperar?</h3>
<ul><li>Retirar residuos superficiales y mejorar la <strong>sensación de limpieza</strong>.</li><li>Facilitar el manejo de <strong>puntos negros y otros comedones seleccionados</strong>.</li><li>Una <strong>textura más suave y una apariencia más hidratada</strong>, según el protocolo.</li><li>Etapas y productos adaptados al estado de tu piel.</li></ul>
<p>Los resultados varían. La limpieza no elimina permanentemente los poros ni sustituye el tratamiento médico del acné, y las lesiones profundas o inflamadas necesitan un manejo diferente.</p>
<h3>¿Cómo es la sesión?</h3>
<p>Se revisa tu piel y se eligen las soluciones; luego se realiza la limpieza y exfoliación con el aplicador, se evalúa si algún comedón necesita extracción adicional y se incorporan la galvánica y la hidratación cuando están indicadas. La sesión dura aproximadamente <strong>una hora y media</strong>, el nivel de dolor estimado es de 2 sobre 10 y termina con recomendaciones para casa.</p>
<p>Está dirigida a <strong>hombres y mujeres con puntos negros, comedones superficiales o textura irregular</strong>, y puede valorarse en piel mixta, grasa o deshidratada. Antes de la cita, cuéntanos si estás en embarazo o lactancia, si tienes marcapasos u otro dispositivo implantado, y qué medicamentos, retinoides o ácidos exfoliantes usas.</p>
<h3>Después de la limpieza</h3>
<p>Usa una limpieza suave y una hidratante no comedogénica, evita frotar o manipular las lesiones y aplica protector solar de amplio espectro con FPS 30 o superior. Puede aparecer enrojecimiento o sensibilidad transitorios; si notas dolor creciente, ampollas, inflamación importante o una reacción persistente, contacta a la clínica.</p>', '<p>When blackheads and uneven texture persist despite your home routine, a professional cleansing can complement your skincare. For this we use <strong>INPURE</strong>, a device that makes it possible to combine <strong>exfoliation, cleansing and hydration in a single session</strong>, with a protocol adapted to your skin''s needs and without resorting to harsh cleansing.</p>
<h3>What is INPURE?</h3>
<p>It is a <strong>professional aesthetic device by GTG Medical</strong>, a South Korean manufacturer. It integrates AquaPeel, hydrogen water and galvanic technology. According to the manufacturer, it provides physical exfoliation using pressurized water and a galvanic function intended to support the permeation of compatible products. It also includes a facial roller.</p>
<h3>Blackheads are not dirt</h3>
<p><strong>Comedones are clogged pores</strong>: they can be open, like blackheads, or closed, like whiteheads. The dark color of a blackhead does not mean the skin is dirty. The INPURE protocol aims to remove surface cells and excess sebum, and to make it easier to extract selected comedones.</p>
<h3>A myth: the current does not «pull out» blackheads</h3>
<p>The galvanic function is an electrical feature used together with the device''s specific products and settings, to complement the application of solutions on the skin. <strong>The current alone does not extract comedones</strong>: the cleansing depends on the work of the applicator, the products and the professional technique.</p>
<h3>What benefits can you expect?</h3>
<ul><li>Removing surface residue and improving the <strong>feeling of cleanliness</strong>.</li><li>Making it easier to manage <strong>blackheads and other selected comedones</strong>.</li><li>A <strong>smoother texture and a more hydrated appearance</strong>, depending on the protocol.</li><li>Steps and products adapted to the condition of your skin.</li></ul>
<p>Results vary. Cleansing does not permanently eliminate pores or replace the medical treatment of acne, and deep or inflamed lesions need a different approach.</p>
<h3>What is the session like?</h3>
<p>Your skin is assessed and the solutions are chosen; then cleansing and exfoliation are performed with the applicator, any comedones needing additional extraction are evaluated, and the galvanic function and hydration are added when indicated. The session lasts approximately <strong>an hour and a half</strong>, the estimated pain level is 2 out of 10, and it ends with recommendations for home care.</p>
<p>It is intended for <strong>men and women with blackheads, superficial comedones or uneven texture</strong>, and may be considered for combination, oily or dehydrated skin. Before your appointment, let us know if you are pregnant or breastfeeding, if you have a pacemaker or another implanted device, and which medications, retinoids or exfoliating acids you use.</p>
<h3>After the cleansing</h3>
<p>Use a gentle cleanser and a non-comedogenic moisturizer, avoid rubbing or picking at lesions, and apply broad-spectrum sunscreen with SPF 30 or higher. Temporary redness or sensitivity may occur; if you notice increasing pain, blisters, significant swelling or a persistent reaction, contact the clinic.</p>', 'Dra. Natalia Elejalde', 0, 1, '2026-10-12 07:50:00', 'INPURE en Rionegro: limpieza facial con tecnología coreana', 'INPURE in Rionegro: facial cleansing with Korean technology', 'Qué es INPURE, cómo combina exfoliación con agua a presión, limpieza e hidratación, qué puede y qué no puede hacer por tus puntos negros y cómo cuidar tu piel.', 'What INPURE is, how it combines pressurized-water exfoliation, cleansing and hydration, what it can and cannot do for blackheads, and how to care for your skin.', '2026-10-12 07:50:00', '2026-10-12 07:50:00');

INSERT INTO pages (slug, title, content_html, meta_description, is_active, updated_at, title_en, content_html_en, meta_description_en) VALUES
('politica-de-privacidad', 'Política de tratamiento de datos personales', '<p><em>Texto de referencia. Revísalo con tu asesor legal antes de publicarlo.</em></p>
<h3>1. Responsable del tratamiento</h3>
<p>Dra. Natalia Elejalde – Medicina Estética Rionegro, con domicilio en Calle 42 #56-39, CC Savanna Plaza, oficina 801, Rionegro (Antioquia), correo dranataliaelejalde@outlook.com y teléfono 314 696 2940.</p>
<h3>2. Marco legal</h3>
<p>Esta política se rige por la Ley 1581 de 2012, el Decreto 1377 de 2013 (compilado en el Decreto 1074 de 2015) y demás normas colombianas sobre protección de datos personales.</p>
<h3>3. Datos que recolectamos</h3>
<ul><li>Datos de identificación y contacto: nombre, documento, celular, correo y dirección.</li><li>Datos de compra: productos adquiridos, valores, método de pago y estado del pedido. No almacenamos datos de tarjetas: los pagos en línea se procesan directamente en la pasarela de pagos.</li><li>Mensajes enviados a través de los formularios del sitio.</li></ul>
<p>Los datos de salud que se obtengan durante la consulta médica se tratan como datos sensibles y se gestionan conforme a la normatividad de historia clínica; no se recolectan a través de este sitio web.</p>
<h3>4. Finalidades</h3>
<ul><li>Responder consultas y agendar citas.</li><li>Procesar, enviar y facturar los pedidos de la tienda en línea.</li><li>Enviar información sobre el estado de los pedidos y de los servicios contratados.</li><li>Enviar información comercial, promociones y novedades, únicamente si el titular lo autoriza.</li><li>Cumplir obligaciones legales, contables y tributarias.</li></ul>
<h3>5. Derechos del titular</h3>
<p>Como titular puedes conocer, actualizar, rectificar y suprimir tus datos, solicitar prueba de la autorización otorgada, ser informado sobre el uso de tus datos, revocar la autorización y presentar quejas ante la Superintendencia de Industria y Comercio.</p>
<h3>6. Cómo ejercer tus derechos</h3>
<p>Escríbenos a dranataliaelejalde@outlook.com indicando tu nombre, documento y la solicitud. Atenderemos consultas en un máximo de 10 días hábiles y reclamos en un máximo de 15 días hábiles, conforme a la ley.</p>
<h3>7. Seguridad</h3>
<p>Aplicamos medidas técnicas y administrativas razonables para proteger tu información contra acceso no autorizado, pérdida o alteración.</p>
<h3>8. Vigencia</h3>
<p>Esta política rige a partir de su publicación y los datos se conservarán durante el tiempo necesario para cumplir las finalidades descritas y las obligaciones legales.</p>', 'Política de tratamiento de datos personales de Medicina Estética Rionegro – Dra. Natalia Elejalde.', 1, '2026-10-11 09:00:00', 'Personal Data Protection Policy', '<p><em>Reference text. Please have it reviewed by your legal advisor before publishing.</em></p>
<h3>1. Data controller</h3>
<p>Dr. Natalia Elejalde – Aesthetic Medicine Rionegro, located at Calle 42 #56-39, Savanna Plaza Mall, office 801, Rionegro (Antioquia, Colombia), email dranataliaelejalde@outlook.com, phone +57 314 696 2940.</p>
<h3>2. Legal framework</h3>
<p>This policy is governed by Colombian Law 1581 of 2012, Decree 1377 of 2013 (compiled in Decree 1074 of 2015) and other Colombian regulations on personal data protection.</p>
<h3>3. Data we collect</h3>
<ul><li>Identification and contact data: name, ID number, mobile phone, email and address.</li><li>Purchase data: products purchased, amounts, payment method and order status. We do not store card details: online payments are processed directly by the payment gateway.</li><li>Messages sent through the website forms.</li></ul>
<p>Health data obtained during medical consultations is treated as sensitive data and managed in accordance with medical records regulations; it is not collected through this website.</p>
<h3>4. Purposes</h3>
<ul><li>Answering inquiries and scheduling appointments.</li><li>Processing, shipping and invoicing online shop orders.</li><li>Sending information about the status of orders and purchased services.</li><li>Sending marketing information, promotions and news, only if the data subject authorizes it.</li><li>Complying with legal, accounting and tax obligations.</li></ul>
<h3>5. Your rights</h3>
<p>As the data subject you may access, update, correct and delete your data, request proof of the authorization granted, be informed about how your data is used, revoke your authorization and file complaints with the Superintendence of Industry and Commerce (SIC).</p>
<h3>6. How to exercise your rights</h3>
<p>Write to dranataliaelejalde@outlook.com stating your name, ID number and request. Inquiries will be answered within 10 business days and claims within 15 business days, as required by law.</p>
<h3>7. Security</h3>
<p>We apply reasonable technical and administrative measures to protect your information against unauthorized access, loss or alteration.</p>
<h3>8. Validity</h3>
<p>This policy is effective from its publication, and data will be kept for as long as necessary to fulfill the purposes described and our legal obligations.</p>', 'Personal data protection policy of Aesthetic Medicine Rionegro – Dr. Natalia Elejalde.'),
('terminos-y-condiciones', 'Términos y condiciones de compra', '<p><em>Texto de referencia. Revísalo con tu asesor legal antes de publicarlo.</em></p>
<h3>1. Generalidades</h3>
<p>Estos términos regulan las compras realizadas en la tienda en línea de Medicina Estética Rionegro – Dra. Natalia Elejalde. Al realizar un pedido aceptas estas condiciones y nuestra Política de tratamiento de datos.</p>
<h3>2. Precios y pagos</h3>
<p>Los precios se expresan en pesos colombianos (COP) e incluyen los impuestos aplicables. Los pagos en línea se procesan a través de la pasarela Wompi (Bancolombia); también puedes pagar por transferencia bancaria u otros medios habilitados al finalizar la compra. Un pedido se considera confirmado cuando el pago es aprobado.</p>
<h3>3. Paquetes de tratamientos</h3>
<ul><li>Todo paquete de tratamiento médico requiere una valoración médica previa que determinará si eres candidata(o) al procedimiento.</li><li>Si en la valoración se determina que el tratamiento no es adecuado para ti, podrás cambiarlo por otro tratamiento o solicitar la devolución del dinero.</li><li>Las sesiones deben agendarse previamente por WhatsApp o teléfono y tienen la vigencia indicada en la descripción del paquete.</li></ul>
<h3>4. Envíos</h3>
<p>Realizamos envíos a toda Colombia a través de empresas transportadoras. El tiempo estimado de entrega es de 2 a 6 días hábiles según el destino. También puedes recoger tu pedido sin costo en el consultorio (CC Savanna Plaza, oficina 801, Rionegro).</p>
<h3>5. Derecho de retracto</h3>
<p>De acuerdo con el artículo 47 de la Ley 1480 de 2011, en las compras a distancia tienes derecho a retractarte dentro de los cinco (5) días hábiles siguientes a la entrega del producto, siempre que este se devuelva sin uso, en su empaque original y en las mismas condiciones en que lo recibiste. Por razones de higiene y seguridad, no aplica a productos cosméticos abiertos o usados. En los servicios, el retracto aplica mientras no se haya iniciado su prestación.</p>
<h3>6. Garantías y reversión del pago</h3>
<p>Si recibes un producto defectuoso o diferente al solicitado, contáctanos dentro de los 5 días hábiles siguientes a la entrega para gestionar el cambio o la devolución. La reversión del pago se gestiona conforme al artículo 51 de la Ley 1480 de 2011.</p>
<h3>7. Contacto</h3>
<p>Para cualquier inquietud escríbenos a dranataliaelejalde@outlook.com o al WhatsApp 314 696 2940.</p>', 'Términos y condiciones de la tienda en línea de Medicina Estética Rionegro: pagos, envíos, retracto y garantías.', 1, '2026-10-11 09:00:00', 'Terms and Conditions of Sale', '<p><em>Reference text. Please have it reviewed by your legal advisor before publishing.</em></p>
<h3>1. General</h3>
<p>These terms govern purchases made in the online shop of Aesthetic Medicine Rionegro – Dr. Natalia Elejalde. By placing an order you accept these conditions and our Privacy Policy.</p>
<h3>2. Prices and payments</h3>
<p>Prices are shown in Colombian pesos (COP) and include applicable taxes. Online payments are processed through the Wompi payment gateway (Bancolombia); you can also pay by bank transfer or other methods enabled at checkout. An order is confirmed once the payment is approved.</p>
<h3>3. Treatment packages</h3>
<ul><li>Every medical treatment package requires a prior medical assessment to determine whether you are a suitable candidate for the procedure.</li><li>If the assessment determines that the treatment is not suitable for you, you may exchange it for another treatment or request a refund.</li><li>Sessions must be booked in advance via WhatsApp or phone and are valid for the period stated in the package description.</li></ul>
<h3>4. Shipping</h3>
<p>We ship anywhere in Colombia through courier companies. Estimated delivery time is 2 to 6 business days depending on the destination. You can also pick up your order free of charge at the clinic (Savanna Plaza Mall, office 801, Rionegro).</p>
<h3>5. Right of withdrawal</h3>
<p>In accordance with Article 47 of Colombian Law 1480 of 2011, for distance purchases you have the right to withdraw within five (5) business days after receiving the product, provided it is returned unused, in its original packaging and in the same condition in which you received it. For hygiene and safety reasons, this does not apply to opened or used cosmetic products. For services, withdrawal applies as long as the service has not started.</p>
<h3>6. Warranties and payment reversal</h3>
<p>If you receive a defective product or one different from what you ordered, contact us within 5 business days of delivery to arrange an exchange or return. Payment reversals are handled in accordance with Article 51 of Law 1480 of 2011.</p>
<h3>7. Contact</h3>
<p>For any questions write to dranataliaelejalde@outlook.com or WhatsApp +57 314 696 2940.</p>', 'Terms and conditions of the Aesthetic Medicine Rionegro online shop: payments, shipping, withdrawal and warranties.');

INSERT INTO team_members (name, role, photo, bio, sort_order, is_active, role_en, bio_en) VALUES
('Natalia Elejalde', 'Doctora', '2019/04/doctora-natalia-elejalde-1140x1166.jpg', 'Fundadora y directora médica.', 1, 1, 'Physician', 'Founder and medical director.'),
('Carolina Arbeláez', 'Aux. de Enfermería', '2019/04/image-19-1-1140x1166.jpg', NULL, 2, 1, 'Nursing Assistant', NULL);

INSERT INTO testimonials (name, role, content, photo, sort_order, is_active, role_en, content_en) VALUES
('Mary G.', 'Paciente', 'Pensaba que iba a tener que soportar esta cicatriz toda mi vida, pero descubrí que siempre puedo tener una mejor versión de mi piel y mi cuerpo en las manos adecuadas.', '2019/04/image-27-220x220.jpg', 1, 1, 'Patient', 'I thought I would have to live with this scar for the rest of my life, but I discovered that I can always have a better version of my skin and my body in the right hands.');

INSERT INTO product_categories (id, name, slug, description, image, sort_order, is_active, name_en, description_en) VALUES
(1, 'Paquetes de tratamientos', 'paquetes', 'Compra tus sesiones en línea y recibe 10% de descuento en tu primera compra. Incluye valoración médica.', '2025/01/TRATAMIENTOS-ANTIEDAD-RIONEGRO-683x1024.jpg', 1, 1, 'Treatment packages', 'Buy your sessions online and get 10% off your first purchase. A medical assessment is included.'),
(2, 'Cuidado facial', 'cuidado-facial', 'Dermocosméticos recomendados por la Dra. Natalia Elejalde para el cuidado diario de tu piel.', NULL, 2, 1, 'Facial care', 'Dermocosmetics recommended by Dr. Natalia Elejalde for your daily skin care routine.'),
(3, 'Cuidado corporal', 'cuidado-corporal', 'Productos para complementar tus tratamientos corporales en casa.', NULL, 3, 1, 'Body care', 'Products to complement your body treatments at home.'),
(4, 'Cuidado capilar', 'cuidado-capilar', 'Fortalece tu cabello y previene la caída con productos especializados.', NULL, 4, 1, 'Hair care', 'Strengthen your hair and prevent hair loss with specialized products.');

INSERT INTO products (id, category_id, treatment_id, product_type, name, slug, sku, brand, short_description, description_html, price, compare_price, manage_stock, stock, image, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, name_en, short_description_en, description_html_en, seo_title_en, meta_description_en) VALUES
(1, 1, 24, 'servicio', 'Paquete Clean Skin Pro · 3 sesiones', 'paquete-clean-skin-pro-3-sesiones', 'DEMO-PKG-001', NULL, 'Limpieza facial profunda con alta tecnología. Tres sesiones para una piel limpia, uniforme y luminosa.', '<p>Protocolo de limpieza facial profunda con tecnología de última generación que remueve impurezas, controla la grasa y mejora la textura de la piel.</p><p><strong>Incluye valoración médica.</strong> Antes de iniciar, la Dra. Natalia Elejalde evaluará tu caso para confirmar que el tratamiento es adecuado para ti. Agenda tus sesiones por WhatsApp después de la compra.</p>', 420000, 480000, 0, 0, '2025/10/CLEAR-SKIN-PRO-683x1024.jpg', 1, 1, 1, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Clean Skin Pro Package · 3 sessions', 'Deep facial cleansing with advanced technology. Three sessions for clean, even and radiant skin.', '<p>A deep facial cleansing protocol using state-of-the-art technology that removes impurities, controls oiliness and improves skin texture.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>', NULL, NULL),
(2, 1, 29, 'servicio', 'Paquete Skin Luminous · 3 sesiones', 'paquete-skin-luminous-3-sesiones', 'DEMO-PKG-002', NULL, 'Protocolo de luminosidad e hidratación profunda para una piel radiante.', '<p>Tratamiento diseñado para devolverle a tu piel su brillo natural, hidratación y uniformidad.</p><p><strong>Incluye valoración médica.</strong> Antes de iniciar, la Dra. Natalia Elejalde evaluará tu caso para confirmar que el tratamiento es adecuado para ti. Agenda tus sesiones por WhatsApp después de la compra.</p>', 540000, 600000, 0, 0, '2025/01/SKIN-LUMIONOUS-RIONEGRO-683x1024.jpg', 1, 1, 2, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Skin Luminous Package · 3 sessions', 'A radiance and deep-hydration protocol for glowing skin.', '<p>A treatment designed to restore your skin’s natural glow, hydration and evenness.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>', NULL, NULL),
(3, 1, 49, 'servicio', 'Paquete Depilación Láser Axilas · 6 sesiones', 'paquete-depilacion-laser-axilas-6-sesiones', 'DEMO-PKG-003', NULL, 'Depilación con láser diodo de alta potencia: resultados duraderos y sesiones rápidas.', '<p>Seis sesiones de depilación con láser diodo de alta potencia en axilas. Tecnología con certificación europea y FDA.</p><p><strong>Incluye valoración médica.</strong> Antes de iniciar, la Dra. Natalia Elejalde evaluará tu caso para confirmar que el tratamiento es adecuado para ti. Agenda tus sesiones por WhatsApp después de la compra.</p>', 390000, NULL, 0, 0, '2025/01/LASER-DE-DIODO-DE-ALTA-POTENCIA-PARA-DEPILACION-RIONEGRO-1024x684.jpg', 1, 1, 3, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Underarm Laser Hair Removal Package · 6 sessions', 'High-power diode laser hair removal: long-lasting results and quick sessions.', '<p>Six sessions of high-power diode laser hair removal for the underarms. Technology certified in Europe and by the FDA.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>', NULL, NULL),
(4, 1, 35, 'servicio', 'Paquete Tratamiento Preventivo Capilar · 4 sesiones', 'paquete-tratamiento-preventivo-capilar-4-sesiones', 'DEMO-PKG-004', NULL, 'Fortalece la fibra capilar y previene la caída del cabello.', '<p>Protocolo de cuatro sesiones para fortalecer el cuero cabelludo, estimular el crecimiento y prevenir la caída.</p><p><strong>Incluye valoración médica.</strong> Antes de iniciar, la Dra. Natalia Elejalde evaluará tu caso para confirmar que el tratamiento es adecuado para ti. Agenda tus sesiones por WhatsApp después de la compra.</p>', 480000, NULL, 0, 0, '2025/01/TRATAMIENTOS-CAPILARES-RIONEGRO-1024x683.jpg', 0, 1, 4, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Preventive Hair Treatment Package · 4 sessions', 'Strengthens the hair fiber and prevents hair loss.', '<p>A four-session protocol to strengthen the scalp, stimulate growth and prevent hair loss.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>', NULL, NULL),
(5, 2, 20, 'fisico', 'Sérum hidratante con ácido hialurónico 30 ml', 'serum-hidratante-con-acido-hialuronico-30-ml', 'DEMO-FAC-001', NULL, 'Hidratación intensa para todo tipo de piel. Uso diario, mañana y noche.', '<p>Sérum ligero de rápida absorción con ácido hialurónico de diferentes pesos moleculares. Aplica 3 a 4 gotas sobre la piel limpia antes de tu crema hidratante.</p>', 135000, NULL, 1, 12, NULL, 0, 1, 5, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Hyaluronic Acid Hydrating Serum 30 ml', 'Intense hydration for all skin types. For daily use, morning and night.', '<p>A lightweight, fast-absorbing serum with multi-weight hyaluronic acid. Apply 3 to 4 drops to clean skin before your moisturizer.</p>', NULL, NULL),
(6, 2, 33, 'fisico', 'Protector solar facial FPS 50+ con color', 'protector-solar-facial-fps-50-con-color', 'DEMO-FAC-002', NULL, 'Protección de amplio espectro con acabado natural. Ideal para pieles con manchas.', '<p>Protector solar de uso diario con filtros UVA/UVB y color universal. Reaplica cada 3 horas.</p>', 98000, 110000, 1, 20, NULL, 1, 1, 6, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Tinted Facial Sunscreen SPF 50+', 'Broad-spectrum protection with a natural finish. Ideal for skin with dark spots.', '<p>Daily sunscreen with UVA/UVB filters and a universal tint. Reapply every 3 hours.</p>', NULL, NULL),
(7, 3, 38, 'fisico', 'Crema reafirmante corporal 200 ml', 'crema-reafirmante-corporal-200-ml', 'DEMO-COR-001', NULL, 'Complemento ideal para tus tratamientos de flacidez y moldeamiento.', '<p>Crema de textura ligera que ayuda a mejorar la firmeza y elasticidad de la piel. Aplica con masajes ascendentes dos veces al día.</p>', 120000, NULL, 1, 8, NULL, 0, 1, 7, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Firming Body Cream 200 ml', 'The perfect complement to your skin-laxity and body-contouring treatments.', '<p>A lightweight cream that helps improve skin firmness and elasticity. Apply with upward massage twice a day.</p>', NULL, NULL),
(8, 4, 36, 'fisico', 'Shampoo fortalecedor anticaída 250 ml', 'shampoo-fortalecedor-anticaida-250-ml', 'DEMO-CAP-001', NULL, 'Limpieza suave que fortalece el cabello desde la raíz.', '<p>Shampoo con activos que fortalecen la fibra capilar y ayudan a disminuir la caída. Complemento de los tratamientos capilares.</p>', 85000, NULL, 1, 15, NULL, 0, 1, 8, NULL, NULL, '2026-10-11 09:00:00', '2026-10-11 09:00:00', 'Anti-Hair-Loss Strengthening Shampoo 250 ml', 'Gentle cleansing that strengthens hair from the root.', '<p>A shampoo with active ingredients that strengthen the hair fiber and help reduce hair loss. A complement to our hair treatments.</p>', NULL, NULL);

INSERT INTO coupons (code, description, discount_type, discount_value, min_subtotal, max_uses, used_count, first_order_only, starts_at, expires_at, is_active, created_at) VALUES
('PRIMERAVEZ', 'Oferta de primera vez: 10% de descuento', 'percent', 10, 0, NULL, 0, 1, NULL, NULL, 1, '2026-10-11 09:00:00');

-- =====================================================================
--  Mapa corporal interactivo: zonas iniciales de cada tratamiento
--  (requiere la columna treatments.body_zones, ya incluida en schema.sql)
-- =====================================================================
UPDATE treatments SET body_zones = '';
UPDATE treatments SET body_zones = '1' WHERE slug IN ('tratamietos-de-papada', 'tratamientos-para-cuello', 'liftera-2-hifu');
UPDATE treatments SET body_zones = '1,5,6,7' WHERE slug = 'tratamiento-de-enzimas-recombinandes';
UPDATE treatments SET body_zones = '1,2,3,4,5,6,7,8,9,10,11,13' WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal';
UPDATE treatments SET body_zones = '1,2,3,4,5,6,7,8,9,10,12,13' WHERE slug IN ('lipo-ai-laserlipolisis', 'laser-lipolisis-rionegro');
UPDATE treatments SET body_zones = '2,3,6,7,10,11,12,13' WHERE slug = 'tratamientos-para-flacidez';
UPDATE treatments SET body_zones = '4,6,7,8,12,13' WHERE slug = 'tratamiento-de-tonificacion-muscular';
UPDATE treatments SET body_zones = '5,6,7' WHERE slug = 'tratamientos-para-fibrosis';
UPDATE treatments SET body_zones = '5,6,7,12' WHERE slug = 'postquirurgicos';
UPDATE treatments SET body_zones = '12,13' WHERE slug = 'tratamiento-para-celulitis';
UPDATE treatments SET body_zones = '10,11,13' WHERE slug = 'tratamiento-de-aranitas-corporales';
UPDATE treatments SET body_zones = '9,12' WHERE slug = 'tratamientos-para-gluteos';
UPDATE treatments SET body_zones = '2,10,11' WHERE slug = 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima';

-- Estos tratamientos corporales también están disponibles para hombres (for_men = 1).
UPDATE treatments SET for_men = 1 WHERE slug IN ('tratamietos-de-papada', 'tratamientos-para-cuello', 'tratamiento-de-enzimas-recombinandes', 'tratamientos-de-reduccion-y-moldeamiento-corporal', 'tratamientos-para-flacidez', 'tratamientos-para-fibrosis', 'tratamientos-para-gluteos', 'tratamiento-para-celulitis', 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima');

-- =====================================================================
--  Tienda: zonas de envío de ejemplo y peso de los productos de ejemplo
-- =====================================================================
-- Zonas de envío de ejemplo (el cliente ajusta precios en Admin > Envíos).
-- Solo se crean si la tabla shipping_zones está vacía. Códigos DANE de app/data/colombia.php.
SET @seed_zones = (SELECT IF(COUNT(*) = 0, 1, 0) FROM shipping_zones);
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Rionegro y Oriente cercano', 'Rionegro y municipios vecinos del Oriente antioqueño.', NULL, 9000, 3000, 'global', NULL, 1, 2, 1, 0, 1, 10 FROM DUAL WHERE @seed_zones = 1;
SET @z1 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z1 AS z, '05' AS d, '05615' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05440' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05148' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05376' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05318' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05607' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05697' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05674' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Medellín y Valle de Aburrá', 'Medellín, Bello, Itagüí, Envigado, Sabaneta, La Estrella, Caldas, Copacabana, Girardota y Barbosa.', NULL, 11000, 5000, 'global', NULL, 1, 3, 1, 0, 1, 20 FROM DUAL WHERE @seed_zones = 1;
SET @z2 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z2 AS z, '05' AS d, '05001' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05088' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05360' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05266' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05631' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05380' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05129' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05212' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05308' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05079' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Resto de Antioquia', 'Los demás municipios de Antioquia.', NULL, 15000, 5000, 'global', NULL, 2, 4, 1, 0, 1, 30 FROM DUAL WHERE @seed_zones = 1;
SET @z3 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z3 AS z, '05' AS d, NULL AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Ciudades principales', 'Bogotá, Cali, Barranquilla, Cartagena, Bucaramanga, Pereira, Manizales, Armenia, Ibagué, Cúcuta, Santa Marta, Villavicencio, Neiva, Pasto, Montería, Popayán, Tunja, Valledupar y Sincelejo.', NULL, 17000, 5000, 'global', NULL, 2, 5, 1, 0, 1, 40 FROM DUAL WHERE @seed_zones = 1;
SET @z4 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z4 AS z, '11' AS d, '11001' AS m
    UNION ALL SELECT @z4 AS z, '76' AS d, '76001' AS m
    UNION ALL SELECT @z4 AS z, '08' AS d, '08001' AS m
    UNION ALL SELECT @z4 AS z, '13' AS d, '13001' AS m
    UNION ALL SELECT @z4 AS z, '68' AS d, '68001' AS m
    UNION ALL SELECT @z4 AS z, '66' AS d, '66001' AS m
    UNION ALL SELECT @z4 AS z, '17' AS d, '17001' AS m
    UNION ALL SELECT @z4 AS z, '63' AS d, '63001' AS m
    UNION ALL SELECT @z4 AS z, '73' AS d, '73001' AS m
    UNION ALL SELECT @z4 AS z, '54' AS d, '54001' AS m
    UNION ALL SELECT @z4 AS z, '47' AS d, '47001' AS m
    UNION ALL SELECT @z4 AS z, '50' AS d, '50001' AS m
    UNION ALL SELECT @z4 AS z, '41' AS d, '41001' AS m
    UNION ALL SELECT @z4 AS z, '52' AS d, '52001' AS m
    UNION ALL SELECT @z4 AS z, '23' AS d, '23001' AS m
    UNION ALL SELECT @z4 AS z, '19' AS d, '19001' AS m
    UNION ALL SELECT @z4 AS z, '15' AS d, '15001' AS m
    UNION ALL SELECT @z4 AS z, '20' AS d, '20001' AS m
    UNION ALL SELECT @z4 AS z, '70' AS d, '70001' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Resto del país', 'Cualquier otro municipio de Colombia.', NULL, 24000, 6000, 'global', NULL, 3, 7, 1, 1, 1, 50 FROM DUAL WHERE @seed_zones = 1;
SET @z5 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Zonas de difícil acceso', 'San Andrés y Providencia, Amazonas, Guainía, Guaviare, Vaupés y Vichada. Sin pago contra entrega ni envío gratis.', NULL, 37000, 12000, 'never', NULL, 5, 10, 0, 0, 1, 60 FROM DUAL WHERE @seed_zones = 1;
SET @z6 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z6 AS z, '88' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '91' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '94' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '95' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '97' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '99' AS d, NULL AS m
  ) t WHERE @seed_zones = 1;

UPDATE products SET weight_grams = 120 WHERE sku = 'DEMO-FAC-001';
UPDATE products SET weight_grams = 150 WHERE sku = 'DEMO-FAC-002';
UPDATE products SET weight_grams = 300 WHERE sku = 'DEMO-COR-001';
UPDATE products SET weight_grams = 350 WHERE sku = 'DEMO-CAP-001';

-- =====================================================================
--  Servicios de diciembre de 2026 (fichas de la Dra. Natalia Elejalde)
-- =====================================================================
INSERT IGNORE INTO treatments (category_id, slug, title, excerpt, image, intro_html, body_html, for_women, for_men, has_page, is_featured, is_active, sort_order, seo_title, meta_description, created_at, updated_at, title_en, excerpt_en, intro_html_en, body_html_en, seo_title_en, meta_description_en) VALUES
(1, 'radiesse', 'Radiesse®', 'Bioestimulación de colágeno con hidroxiapatita de calcio.', '2025/01/MARCACION-MANDIBULAR-RIONEGRO-683x1024.jpg', '<p><strong>Bioestimulación de colágeno con hidroxiapatita de calcio.</strong></p>
<p>Radiesse, de Merz Aesthetics, es un implante inyectable reabsorbible. Sus microesferas de hidroxiapatita de calcio (CaHA) están suspendidas en un gel. El gel puede aportar soporte o volumen inicial según la técnica y las partículas favorecen la formación progresiva de colágeno. Radiesse (+) contiene lidocaína; es una presentación distinta. [1]</p>', '<h3>Indicaciones</h3>
<p>Puede considerarse para corregir surcos faciales moderados o marcados y, según la presentación y la ficha aplicable, para recuperar volumen en el dorso de las manos o mejorar el contorno mandibular. La firmeza y el volumen son objetivos distintos: en consulta definimos cuál necesitas. El escote tiene indicaciones específicas en algunos mercados. No se presume el mismo uso para labios, ojeras ni otras zonas. [1]</p>
<h3>Cuidados previos</h3>
<p>Acude con la piel limpia. Informa sobre alergias, herpes, enfermedades, medicamentos y suplementos, y sobre rellenos, hilos, cirugías y procedimientos previos en la zona. Si tomas anticoagulantes o antiagregantes, no los suspendas por tu cuenta. Avisa si tienes una infección o un procedimiento dental próximo.</p>
<h3>Duración del tratamiento</h3>
<p>La duración de la cita depende del área, la preparación y el plan individual; se confirma al agendar. El soporte inicial puede apreciarse pronto, pero la hinchazón puede distorsionarlo. La remodelación se desarrolla durante los meses siguientes. La necesidad de retoque o mantenimiento se determina en el control. [1]</p>
<h3>Dolor y tolerancia</h3>
<p>Puedes sentir pinchazos, presión o ardor breve. La versión (+) contiene anestésico local y el equipo médico define otras medidas de confort según tus antecedentes. Informa si tienes alergia a la lidocaína. [1]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>No se aplica si hay alergia a sus componentes, antecedentes de anafilaxia o múltiples alergias graves, o trastornos hemorrágicos. Si la presentación contiene lidocaína, no se usa ante alergia a anestésicos tipo amida. Se aplaza ante infección o inflamación activa, embarazo y lactancia. Los trastornos autoinmunes y la tendencia a cicatrización anormal requieren evaluación. [1]</p>
<h3>Cuidados posteriores</h3>
<p>Mantén la zona limpia. Durante las primeras 24 horas evita ejercicio intenso, sol directo y calor excesivo; sigue el plazo individual si persiste la irritación. No presiones ni manipules la zona salvo indicación médica. No adoptes rutinas de masaje de otros inyectables. Si te toman una radiografía o tomografía, informa que recibiste CaHA, porque puede verse en las imágenes. [1]</p>
<h3>Posibles efectos secundarios</h3>
<p>Rojez, edema, sensibilidad, moretones y molestias en los puntos de aplicación suelen ser temporales. Consulta si aparece fiebre, calor local que aumenta, secreción o bultos persistentes. También pueden aparecer nódulos, inflamación tardía o infección. La hialuronidasa no disuelve la CaHA. <strong>Busca atención urgente y avisa a la clínica si aparece dolor intenso o inusual, piel pálida, grisácea o violácea, visión borrosa o pérdida de visión, debilidad súbita o dificultad para hablar. Estos síntomas pueden indicar una obstrucción vascular.</strong> [1, 2]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://radiesse.com/professionals/practice-resources/" target="_blank" rel="noopener noreferrer">Merz Aesthetics · Radiesse: indicaciones e información de seguridad</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · Riesgos generales de rellenos inyectables</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Consulta de registros sanitarios</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 151, 'Radiesse® en Rionegro', 'Bioestimulación de colágeno con hidroxiapatita de calcio. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'Radiesse®', 'Collagen biostimulation with calcium hydroxylapatite.', '<p><strong>Collagen biostimulation with calcium hydroxylapatite.</strong></p>
<p>Radiesse, by Merz Aesthetics, is a resorbable injectable implant. Its calcium hydroxylapatite (CaHA) microspheres are suspended in a gel. The gel can provide initial support or volume depending on the technique, and the particles promote the gradual formation of collagen. Radiesse (+) contains lidocaine; it is a different presentation. [1]</p>', '<h3>Indications</h3>
<p>It may be considered to correct moderate to severe facial folds and, depending on the presentation and the applicable labeling, to restore volume on the back of the hands or improve the jawline contour. Firmness and volume are different goals: at your consultation we define which one you need. The décolletage has specific indications in some markets. The same use is not assumed for lips, under-eyes or other areas. [1]</p>
<h3>Before your treatment</h3>
<p>Come with clean skin. Tell us about allergies, herpes, medical conditions, medications and supplements, and about previous fillers, threads, surgeries and procedures in the area. If you take anticoagulants or antiplatelet drugs, do not stop them on your own. Let us know if you have an infection or an upcoming dental procedure.</p>
<h3>Treatment duration</h3>
<p>The length of the appointment depends on the area, the preparation and the individual plan; it is confirmed when you book. The initial support may be visible early, but swelling can distort it. Remodeling develops over the following months. The need for a touch-up or maintenance is determined at the follow-up visit. [1]</p>
<h3>Pain and tolerance</h3>
<p>You may feel pricks, pressure or brief burning. The (+) version contains a local anesthetic, and the medical team defines other comfort measures according to your history. Tell us if you are allergic to lidocaine. [1]</p>
<h3>Contraindications and precautions</h3>
<p>It is not applied if there is an allergy to its components, a history of anaphylaxis or multiple severe allergies, or bleeding disorders. If the presentation contains lidocaine, it is not used in people allergic to amide-type anesthetics. It is postponed in case of active infection or inflammation, pregnancy and breastfeeding. Autoimmune disorders and a tendency to abnormal scarring require evaluation. [1]</p>
<h3>Aftercare</h3>
<p>Keep the area clean. For the first 24 hours avoid intense exercise, direct sun and excessive heat; follow your individual timeframe if irritation persists. Do not press or manipulate the area unless medically instructed. Do not adopt massage routines meant for other injectables. If you have an X-ray or CT scan, mention that you received CaHA, because it can be visible in the images. [1]</p>
<h3>Possible side effects</h3>
<p>Redness, swelling, tenderness, bruising and discomfort at the injection points are usually temporary. Contact us if you have fever, increasing local warmth, discharge or persistent lumps. Nodules, delayed inflammation or infection may also occur. Hyaluronidase does not dissolve CaHA. <strong>Seek urgent care and notify the clinic if you have intense or unusual pain, pale, grayish or purplish skin, blurred vision or vision loss, sudden weakness or difficulty speaking. These symptoms may indicate a vascular occlusion.</strong> [1, 2]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://radiesse.com/professionals/practice-resources/" target="_blank" rel="noopener noreferrer">Merz Aesthetics · Radiesse: indications and safety information</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · General risks of injectable fillers</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Sanitary registration lookup</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'Radiesse® in Rionegro', 'Collagen biostimulation with calcium hydroxylapatite. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'),
(1, 'sculptra', 'Sculptra®', 'Bioestimulación progresiva con ácido poli-L-láctico.', '2025/10/RELLENO-SURCO-NASOGENIANO-683x1024.jpg', '<p><strong>Bioestimulación progresiva con ácido poli-L-láctico.</strong></p>
<p>Sculptra, de Galderma, contiene micropartículas de ácido poli-L-láctico (PLLA) que se preparan como una suspensión antes de la aplicación. El PLLA estimula una respuesta del tejido que favorece la formación de colágeno. La plenitud inicial debida al líquido y al edema suele bajar antes de que aparezcan los cambios graduales. [1, 2]</p>', '<h3>Indicaciones</h3>
<p>Se considera para suavizar pliegues y arrugas faciales seleccionadas, como surcos nasolabiales y líneas finas de las mejillas, según la ficha local. Puede servir cuando se busca una mejoría progresiva del soporte facial y la calidad de la piel. No se aplica en el borde rojo del labio ni alrededor de los ojos, conforme a la ficha consultada. [1, 2]</p>
<h3>Cuidados previos</h3>
<p>Acude con la piel limpia. Informa sobre alergias, herpes, enfermedades, medicamentos y suplementos, y sobre rellenos, hilos, cirugías y procedimientos previos en la zona. Si tomas anticoagulantes o antiagregantes, no los suspendas por tu cuenta. Avisa si tienes una infección o un procedimiento dental próximo. Comenta si tienes antecedentes de cicatrices elevadas.</p>
<h3>Duración del tratamiento</h3>
<p>La duración de la cita depende del área, la preparación y el plan individual; se confirma al agendar. Galderma describe habitualmente 2 a 3 sesiones durante varios meses. Un esquema orientativo separa las sesiones por 3 a 4 semanas o más. Los cambios pueden empezar a notarse hacia el primer mes; algunos estudios documentaron mejoría hasta 24 meses. No es una duración garantizada. [1, 2]</p>
<h3>Dolor y tolerancia</h3>
<p>La aplicación puede producir pinchazos y presión. El médico puede usar un anestésico según tu tolerancia y la presentación. Informa si has tenido alguna reacción a lidocaína u otros anestésicos locales. [2]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>No se usa ante alergia a sus componentes, anafilaxia o múltiples alergias graves, ni en personas con antecedentes o susceptibilidad a queloides o cicatrices hipertróficas. Si se utiliza lidocaína, se excluye en caso de alergia a anestésicos tipo amida. Se aplaza si hay lesiones inflamadas o infección en la zona. En embarazo o lactancia se pospone este procedimiento electivo. [1, 2]</p>
<h3>Cuidados posteriores</h3>
<p>Si tu médica te enseña cómo hacerlo y confirma que es apropiado para tu caso, sigue la pauta 5-5-5 de Galderma: masajear durante 5 minutos, 5 veces al día, por 5 días consecutivos. Evita el sol intenso y las lámparas de bronceado hasta que desaparezcan la rojez y la hinchazón. Puedes usar compresa fría con una tela limpia, sin hielo directo, si el equipo la indica. [1]</p>
<h3>Posibles efectos secundarios</h3>
<p>Rojez, edema, sensibilidad, moretones y molestias en los puntos de aplicación suelen ser temporales. Consulta si aparece fiebre, calor local que aumenta, secreción o bultos persistentes. Se han descrito pápulas, nódulos y granulomas que pueden aparecer semanas o meses después. No intentes tratar bultos persistentes en casa. <strong>Busca atención urgente y avisa a la clínica si aparece dolor intenso o inusual, piel pálida, grisácea o violácea, visión borrosa o pérdida de visión, debilidad súbita o dificultad para hablar. Estos síntomas pueden indicar una obstrucción vascular.</strong> [1–3]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://www.sculptrausa.com/explore-sculptra" target="_blank" rel="noopener noreferrer">Galderma · Sculptra: sesiones, cuidados y seguridad</a></li><li><a href="https://www.fda.gov/medical-devices/recently-approved-devices/sculptra-p030050s039" target="_blank" rel="noopener noreferrer">FDA · Evaluación clínica e indicaciones de Sculptra</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · Riesgos generales de rellenos inyectables</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Consulta de registros sanitarios</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 152, 'Sculptra® en Rionegro', 'Bioestimulación progresiva con ácido poli-L-láctico. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'Sculptra®', 'Gradual biostimulation with poly-L-lactic acid.', '<p><strong>Gradual biostimulation with poly-L-lactic acid.</strong></p>
<p>Sculptra, by Galderma, contains poly-L-lactic acid (PLLA) microparticles that are prepared as a suspension before application. PLLA stimulates a tissue response that promotes collagen formation. The initial fullness caused by the liquid and swelling usually subsides before the gradual changes appear. [1, 2]</p>', '<h3>Indications</h3>
<p>It is considered to soften selected facial folds and wrinkles, such as nasolabial folds and fine lines on the cheeks, according to the local labeling. It may be useful when a gradual improvement in facial support and skin quality is desired. It is not applied to the red border of the lip or around the eyes, in accordance with the labeling consulted. [1, 2]</p>
<h3>Before your treatment</h3>
<p>Come with clean skin. Tell us about allergies, herpes, medical conditions, medications and supplements, and about previous fillers, threads, surgeries and procedures in the area. If you take anticoagulants or antiplatelet drugs, do not stop them on your own. Let us know if you have an infection or an upcoming dental procedure. Tell us if you have a history of raised scars.</p>
<h3>Treatment duration</h3>
<p>The length of the appointment depends on the area, the preparation and the individual plan; it is confirmed when you book. Galderma usually describes 2 to 3 sessions over several months. An indicative schedule spaces sessions 3 to 4 weeks apart or more. Changes may begin to be noticeable around the first month; some studies documented improvement for up to 24 months. This duration is not guaranteed. [1, 2]</p>
<h3>Pain and tolerance</h3>
<p>The application may cause pricks and pressure. The physician may use an anesthetic depending on your tolerance and the presentation. Tell us if you have ever had a reaction to lidocaine or other local anesthetics. [2]</p>
<h3>Contraindications and precautions</h3>
<p>It is not used in case of allergy to its components, anaphylaxis or multiple severe allergies, or in people with a history of or susceptibility to keloids or hypertrophic scars. If lidocaine is used, it is ruled out in case of allergy to amide-type anesthetics. It is postponed if there are inflamed lesions or infection in the area. During pregnancy or breastfeeding this elective procedure is deferred. [1, 2]</p>
<h3>Aftercare</h3>
<p>If your doctor teaches you how to do it and confirms that it is appropriate for your case, follow Galderma’s 5-5-5 guideline: massage for 5 minutes, 5 times a day, for 5 consecutive days. Avoid intense sun and tanning lamps until redness and swelling have disappeared. You may use a cold compress with a clean cloth, without direct ice, if the team recommends it. [1]</p>
<h3>Possible side effects</h3>
<p>Redness, swelling, tenderness, bruising and discomfort at the injection points are usually temporary. Contact us if you have fever, increasing local warmth, discharge or persistent lumps. Papules, nodules and granulomas that can appear weeks or months later have been described. Do not try to treat persistent lumps at home. <strong>Seek urgent care and notify the clinic if you have intense or unusual pain, pale, grayish or purplish skin, blurred vision or vision loss, sudden weakness or difficulty speaking. These symptoms may indicate a vascular occlusion.</strong> [1–3]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://www.sculptrausa.com/explore-sculptra" target="_blank" rel="noopener noreferrer">Galderma · Sculptra: sessions, care and safety</a></li><li><a href="https://www.fda.gov/medical-devices/recently-approved-devices/sculptra-p030050s039" target="_blank" rel="noopener noreferrer">FDA · Clinical evaluation and indications of Sculptra</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · General risks of injectable fillers</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Sanitary registration lookup</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'Sculptra® in Rionegro', 'Gradual biostimulation with poly-L-lactic acid. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'),
(1, 'harmonyca-lidocaine', 'HArmonyCa® Lidocaine', 'Ácido hialurónico e hidroxiapatita de calcio en un inyectable híbrido.', '2025/01/BIOESTIMULACION-DE-COLAGENO-RIONEGRO-1-1024x683.jpg', '<p><strong>Ácido hialurónico e hidroxiapatita de calcio en un inyectable híbrido.</strong></p>
<p>HArmonyCa, de Allergan Aesthetics, combina ácido hialurónico reticulado, microesferas de hidroxiapatita de calcio (CaHA) y lidocaína. El gel aporta soporte y volumen inicial; la CaHA contribuye a la remodelación progresiva del colágeno. La lidocaína ayuda a reducir la molestia de la inyección. [1, 2]</p>', '<h3>Indicaciones</h3>
<p>Se valora para mejorar soporte y contorno facial en zonas seleccionadas cuando hay pérdida de volumen o firmeza. La ubicación depende de la anatomía y de la ficha aplicable. Las instrucciones consultadas excluyen labios y región alrededor de la boca, entrecejo, contorno de ojos y zonas con cuerpos extraños. [1, 2]</p>
<h3>Cuidados previos</h3>
<p>Acude con la piel limpia. Informa sobre alergias, herpes, enfermedades, medicamentos y suplementos, y sobre rellenos, hilos, cirugías y procedimientos previos en la zona. Si tomas anticoagulantes o antiagregantes, no los suspendas por tu cuenta. Avisa si tienes una infección o un procedimiento dental próximo. Informa si has reaccionado a lidocaína o tienes problemas de cicatrización.</p>
<h3>Duración del tratamiento</h3>
<p>La duración de la cita depende del área, la preparación y el plan individual; se confirma al agendar. Los estudios han evaluado una aplicación con controles en los meses posteriores. El soporte inicial puede apreciarse pronto; la valoración definitiva se hace cuando disminuye el edema y se ha dado tiempo a la respuesta del tejido. No hay una duración universal. [1, 2]</p>
<h3>Dolor y tolerancia</h3>
<p>Puedes sentir pinchazos, presión o sensibilidad. La presentación contiene lidocaína, pero la sensación varía entre personas y zonas. Comunica de inmediato cualquier dolor súbito o inusual durante la aplicación. [1]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>La ficha consultada excluye, entre otros, embarazo, lactancia, menores de edad, alergia a componentes o anestésicos tipo amida, anafilaxia o múltiples alergias graves, enfermedad autoinmune, trastornos que prolongan el sangrado o afectan la cicatrización, tendencia a queloides o hiperpigmentación y herpes, infección o inflamación cerca del área. El equipo debe revisar toda la ficha local. [1]</p>
<h3>Cuidados posteriores</h3>
<p>Mantén la zona limpia. Durante las primeras 24 horas evita ejercicio intenso, sol directo y calor excesivo; sigue el plazo individual si persiste la irritación. No presiones ni manipules la zona salvo indicación médica. La ficha contempla compresas frías durante el primer día; úsalas sin hielo directo según las indicaciones. Si notas un bulto, comunícate con la clínica antes de intentar corregirlo. [1]</p>
<h3>Posibles efectos secundarios</h3>
<p>Rojez, edema, sensibilidad, moretones y molestias en los puntos de aplicación suelen ser temporales. Consulta si aparece fiebre, calor local que aumenta, secreción o bultos persistentes. También pueden aparecer firmeza, nódulos o cambios de color; algunas reacciones son tardías. La hialuronidasa puede actuar sobre el ácido hialurónico, pero no elimina las partículas de CaHA. <strong>Busca atención urgente y avisa a la clínica si aparece dolor intenso o inusual, piel pálida, grisácea o violácea, visión borrosa o pérdida de visión, debilidad súbita o dificultad para hablar. Estos síntomas pueden indicar una obstrucción vascular.</strong> [1, 3]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://www.allerganaesthetics.ca/content/dam/aa-corporate/ca/our-products/DFU_HArmonyCA%20-%2020097627_2025-12-09.pdf" target="_blank" rel="noopener noreferrer">Allergan Aesthetics · Instrucciones de uso de HArmonyCa Lidocaine</a></li><li><a href="https://doi.org/10.1111/jocd.15706" target="_blank" rel="noopener noreferrer">Urdiales-Gálvez y cols. · Estudio clínico del relleno híbrido</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · Riesgos generales de rellenos inyectables</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Consulta de registros sanitarios</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 153, 'HArmonyCa® Lidocaine en Rionegro', 'Ácido hialurónico e hidroxiapatita de calcio en un inyectable híbrido. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'HArmonyCa® Lidocaine', 'Hyaluronic acid and calcium hydroxylapatite in a hybrid injectable.', '<p><strong>Hyaluronic acid and calcium hydroxylapatite in a hybrid injectable.</strong></p>
<p>HArmonyCa, by Allergan Aesthetics, combines cross-linked hyaluronic acid, calcium hydroxylapatite (CaHA) microspheres and lidocaine. The gel provides initial support and volume; CaHA contributes to the gradual remodeling of collagen. Lidocaine helps reduce injection discomfort. [1, 2]</p>', '<h3>Indications</h3>
<p>It is assessed to improve facial support and contour in selected areas when there is loss of volume or firmness. Placement depends on the anatomy and the applicable labeling. The instructions consulted exclude the lips and the area around the mouth, the glabella, the eye contour and areas with foreign bodies. [1, 2]</p>
<h3>Before your treatment</h3>
<p>Come with clean skin. Tell us about allergies, herpes, medical conditions, medications and supplements, and about previous fillers, threads, surgeries and procedures in the area. If you take anticoagulants or antiplatelet drugs, do not stop them on your own. Let us know if you have an infection or an upcoming dental procedure. Tell us if you have reacted to lidocaine or have healing problems.</p>
<h3>Treatment duration</h3>
<p>The length of the appointment depends on the area, the preparation and the individual plan; it is confirmed when you book. Studies have evaluated one application with follow-up visits in the subsequent months. The initial support may be visible early; the final assessment is made once swelling has decreased and the tissue has had time to respond. There is no universal duration. [1, 2]</p>
<h3>Pain and tolerance</h3>
<p>You may feel pricks, pressure or tenderness. The presentation contains lidocaine, but the sensation varies between people and areas. Report any sudden or unusual pain during the application immediately. [1]</p>
<h3>Contraindications and precautions</h3>
<p>The labeling consulted excludes, among others, pregnancy, breastfeeding, minors, allergy to components or amide-type anesthetics, anaphylaxis or multiple severe allergies, autoimmune disease, disorders that prolong bleeding or affect healing, a tendency to keloids or hyperpigmentation, and herpes, infection or inflammation near the area. The team must review the full local labeling. [1]</p>
<h3>Aftercare</h3>
<p>Keep the area clean. For the first 24 hours avoid intense exercise, direct sun and excessive heat; follow your individual timeframe if irritation persists. Do not press or manipulate the area unless medically instructed. The labeling includes cold compresses during the first day; use them without direct ice and as instructed. If you notice a lump, contact the clinic before trying to correct it. [1]</p>
<h3>Possible side effects</h3>
<p>Redness, swelling, tenderness, bruising and discomfort at the injection points are usually temporary. Contact us if you have fever, increasing local warmth, discharge or persistent lumps. Firmness, nodules or color changes may also occur; some reactions are delayed. Hyaluronidase can act on hyaluronic acid, but it does not remove the CaHA particles. <strong>Seek urgent care and notify the clinic if you have intense or unusual pain, pale, grayish or purplish skin, blurred vision or vision loss, sudden weakness or difficulty speaking. These symptoms may indicate a vascular occlusion.</strong> [1, 3]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://www.allerganaesthetics.ca/content/dam/aa-corporate/ca/our-products/DFU_HArmonyCA%20-%2020097627_2025-12-09.pdf" target="_blank" rel="noopener noreferrer">Allergan Aesthetics · HArmonyCa Lidocaine instructions for use</a></li><li><a href="https://doi.org/10.1111/jocd.15706" target="_blank" rel="noopener noreferrer">Urdiales-Gálvez et al. · Clinical study of the hybrid filler</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · General risks of injectable fillers</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Sanitary registration lookup</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'HArmonyCa® Lidocaine in Rionegro', 'Hyaluronic acid and calcium hydroxylapatite in a hybrid injectable. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'),
(2, 'polinucleotidos-adn-de-salmon', 'Polinucleótidos y ADN de salmón', 'PN y PDRN: familias relacionadas, con formulaciones y usos distintos.', '2025/01/TRATAMIENTO-OJERAS-RIONEGRO-683x1024.jpg', '<p><strong>PN y PDRN: familias relacionadas, con formulaciones y usos distintos.</strong></p>
<p>«ADN de salmón» es un nombre coloquial para preparados de fragmentos purificados de ADN, a menudo obtenidos de peces como salmón o trucha. PN suele referirse a polinucleótidos de cadenas más largas y PDRN a poli(desoxirribonucleótido), con fragmentos generalmente más cortos. «PNR» puede ser una denominación comercial: la etiqueta aclara qué contiene. Los PN se estudian por su capacidad de retener agua y mejorar parámetros de calidad cutánea; el PDRN se estudia por su participación en vías de reparación tisular. El mecanismo no garantiza un beneficio estético. [1, 2]</p>', '<h3>Indicaciones</h3>
<p>Puede valorarse para piel con líneas finas, apariencia deshidratada o pérdida leve de elasticidad, según el producto. Un ensayo comparó PN inyectable con ácido hialurónico no reticulado en el contorno de ojos; sus hallazgos corresponden a esa formulación y protocolo. No todas las ojeras responden igual: pigmento, vasos y surco requieren enfoques distintos. [1, 2]</p>
<h3>Cuidados previos</h3>
<p>Informa sobre alergia a pescado, anestésicos u otros ingredientes, y sobre herpes, medicamentos, rellenos o procedimientos previos. Antes de agendar se debe identificar el producto, su vía y el respaldo sanitario aplicable en Colombia. Una presentación cosmética tópica no es intercambiable con un inyectable. [3]</p>
<h3>Duración del tratamiento</h3>
<p>La duración de la cita depende del área, la preparación y el plan individual; se confirma al agendar. En un ensayo periocular de PN inyectable se estudiaron tres sesiones a intervalos de dos semanas. Esa pauta no se aplica a cualquier PN o PDRN; el esquema y la expectativa de resultados se confirman con la ficha y la valoración. [1]</p>
<h3>Dolor y tolerancia</h3>
<p>Si se trata de un producto permitido para inyección y se indica esa vía, puedes sentir pinchazos, ardor breve o presión. La necesidad de anestesia depende de la presentación y el procedimiento. Una presentación tópica puede producir escozor sin punciones.</p>
<h3>Contraindicaciones y precauciones</h3>
<p>No se usa si existe alergia conocida a un componente. La alergia al pescado requiere evaluar origen y ficha antes de decidir. Se aplaza ante infección, herpes activo, inflamación importante o heridas en la zona. Embarazo, lactancia y trastornos de coagulación requieren revisión previa. La ficha de cada producto determina las exclusiones específicas.</p>
<h3>Cuidados posteriores</h3>
<p>Con uso tópico, respeta las instrucciones del producto. Si hubo inyecciones, mantén la zona limpia, evita frotarla y sigue el plazo indicado para volver al maquillaje, al ejercicio y al calor intenso. No manipules las elevaciones ni hagas masajes por cuenta propia.</p>
<h3>Posibles efectos secundarios</h3>
<p>En inyectables pueden aparecer pequeñas elevaciones en los puntos de aplicación, edema, rojez, sensibilidad o moretones. Avisa si aumentan el calor, la rojez o el dolor, aparece secreción o persisten los bultos. Si se usa una presentación que actúa como relleno facial, se aplican las señales de alarma vascular: <strong>Busca atención urgente y avisa a la clínica si aparece dolor intenso o inusual, piel pálida, grisácea o violácea, visión borrosa o pérdida de visión, debilidad súbita o dificultad para hablar. Estos síntomas pueden indicar una obstrucción vascular.</strong> [2, 4]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://pubmed.ncbi.nlm.nih.gov/32248707/" target="_blank" rel="noopener noreferrer">Lee y cols. · Ensayo comparativo en región periocular</a></li><li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13872329/" target="_blank" rel="noopener noreferrer">Revisión clínica · Polinucleótidos para rejuvenecimiento facial</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Consulta de registros sanitarios</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · Riesgos generales de rellenos inyectables</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 322, 'Polinucleótidos y ADN de salmón en Rionegro', 'PN y PDRN: familias relacionadas, con formulaciones y usos distintos. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'Polynucleotides and Salmon DNA', 'PN and PDRN: related families with different formulations and uses.', '<p><strong>PN and PDRN: related families with different formulations and uses.</strong></p>
<p>“Salmon DNA” is a colloquial name for preparations of purified DNA fragments, often obtained from fish such as salmon or trout. PN usually refers to longer-chain polynucleotides and PDRN to polydeoxyribonucleotide, with generally shorter fragments. “PNR” may be a trade name: the label clarifies what it contains. PNs are studied for their ability to retain water and improve skin quality parameters; PDRN is studied for its role in tissue repair pathways. The mechanism does not guarantee an aesthetic benefit. [1, 2]</p>', '<h3>Indications</h3>
<p>It may be assessed for skin with fine lines, a dehydrated appearance or a mild loss of elasticity, depending on the product. One trial compared injectable PN with non-cross-linked hyaluronic acid around the eyes; its findings correspond to that formulation and protocol. Not all dark circles respond in the same way: pigment, vessels and tear trough require different approaches. [1, 2]</p>
<h3>Before your treatment</h3>
<p>Tell us about allergy to fish, anesthetics or other ingredients, and about herpes, medications, fillers or previous procedures. Before booking, the product, its route and the applicable regulatory backing in Colombia must be identified. A topical cosmetic presentation is not interchangeable with an injectable. [3]</p>
<h3>Treatment duration</h3>
<p>The length of the appointment depends on the area, the preparation and the individual plan; it is confirmed when you book. In a periocular trial of injectable PN, three sessions at two-week intervals were studied. That schedule does not apply to every PN or PDRN; the plan and the expected results are confirmed with the labeling and the assessment. [1]</p>
<h3>Pain and tolerance</h3>
<p>If the product is permitted for injection and that route is indicated, you may feel pricks, brief burning or pressure. The need for anesthesia depends on the presentation and the procedure. A topical presentation may cause stinging without punctures.</p>
<h3>Contraindications and precautions</h3>
<p>It is not used if there is a known allergy to a component. Fish allergy requires evaluating the origin and the labeling before deciding. It is postponed in case of infection, active herpes, significant inflammation or wounds in the area. Pregnancy, breastfeeding and clotting disorders require prior review. The labeling of each product determines the specific exclusions.</p>
<h3>Aftercare</h3>
<p>With topical use, follow the product instructions. If there were injections, keep the area clean, avoid rubbing it and follow the timeframe indicated for returning to makeup, exercise and intense heat. Do not manipulate the bumps or massage the area on your own.</p>
<h3>Possible side effects</h3>
<p>With injectables, small bumps at the injection points, swelling, redness, tenderness or bruising may appear. Let us know if warmth, redness or pain increase, if there is discharge or if the lumps persist. If a presentation that acts as a facial filler is used, the vascular warning signs apply: <strong>Seek urgent care and notify the clinic if you have intense or unusual pain, pale, grayish or purplish skin, blurred vision or vision loss, sudden weakness or difficulty speaking. These symptoms may indicate a vascular occlusion.</strong> [2, 4]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://pubmed.ncbi.nlm.nih.gov/32248707/" target="_blank" rel="noopener noreferrer">Lee et al. · Comparative trial in the periocular region</a></li><li><a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13872329/" target="_blank" rel="noopener noreferrer">Clinical review · Polynucleotides for facial rejuvenation</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Sanitary registration lookup</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/dermal-fillers-soft-tissue-fillers" target="_blank" rel="noopener noreferrer">FDA · General risks of injectable fillers</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'Polynucleotides and Salmon DNA in Rionegro', 'PN and PDRN: related families with different formulations and uses. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'),
(2, 'exosomas-cuidado-de-la-piel', 'Exosomas y cuidado de la piel', 'Qué se está estudiando y por qué importa la vía de aplicación.', NULL, '<p><strong>Qué se está estudiando y por qué importa la vía de aplicación.</strong></p>
<p>Los exosomas son un tipo de vesícula extracelular: partículas muy pequeñas que las células liberan y que pueden transportar señales. Los productos comercializados como exosomas pueden contener mezclas de composición y procedencia distintas. La aplicación tópica en piel intacta, el uso sobre piel recién tratada y la inyección tienen riesgos diferentes. Esta página es informativa; no anuncia una vía o un producto sin verificar. [1–3]</p>', '<h3>Indicaciones</h3>
<p>Un ensayo de 28 personas estudió un preparado específico combinado con microagujas para fotoenvejecimiento y encontró cambios en textura, hidratación, elasticidad y pigmentación. No permite atribuir los resultados a cualquier exosoma ni extenderlos a sueros sobre piel intacta. No se promete tratar la alopecia, las cicatrices ni el melasma con estos productos. [1]</p>
<h3>Cuidados previos</h3>
<p>Antes de decidir, solicita el nombre comercial, composición, fabricante y vía prevista. Informa alergias, herpes, dermatitis, medicamentos y procedimientos recientes. La clínica verifica el estatus sanitario y el uso permitido en Colombia para la presentación concreta. [2–4]</p>
<h3>Duración del tratamiento</h3>
<p>No existe un tiempo ni un número de sesiones universal. La valoración permite confirmar si hay una formulación apropiada y, de ser así, cuánto dura su aplicación. Los esquemas de investigación no equivalen a una recomendación clínica. [1]</p>
<h3>Dolor y tolerancia</h3>
<p>La aplicación sobre piel intacta no implica punciones, aunque puede producir escozor. El dolor de los procedimientos con agujas o láser corresponde al procedimiento y no demuestra que el producto esté actuando. [3]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>Evita productos de origen no verificable o con ingredientes a los que seas alérgica. Aplaza si tienes infección, herpes activo, una herida o dermatitis en la zona. En embarazo o lactancia se revisa la seguridad del producto y se difiere el procedimiento electivo si no está establecida. Un cosmético para piel intacta no debe inyectarse ni aplicarse sobre barrera alterada por defecto. [2, 3]</p>
<h3>Cuidados posteriores</h3>
<p>Después de una aplicación tópica, sigue las instrucciones del producto. Suspéndelo si aparece irritación importante. Si has recibido láser o microagujas, sigue el cuidado indicado para ese procedimiento y no introduzcas sueros sobre piel recién tratada sin indicación médica y respaldo para ese uso. [3]</p>
<h3>Posibles efectos secundarios</h3>
<p>Puede aparecer escozor, rojez o irritación local; la seguridad a largo plazo depende de la formulación y no se conoce bien para todos los preparados. Se han publicado casos de necrosis tras inyección de productos comercializados como exosomas. Si aparecen ampollas, dolor importante, secreción o una rojez que se extiende, consulta. Si tienes dificultad respiratoria, busca urgencias. [2, 3, 5]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://doi.org/10.1111/jocd.15872" target="_blank" rel="noopener noreferrer">Park y cols. · Ensayo comparativo, 2023</a></li><li><a href="https://www.fda.gov/vaccines-blood-biologics/safety-availability-biologics/public-safety-notification-exosome-products" target="_blank" rel="noopener noreferrer">FDA · Alerta de seguridad sobre productos de exosomas</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/microneedling-devices" target="_blank" rel="noopener noreferrer">FDA · Dispositivos de microagujas y combinaciones</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Consulta de registros sanitarios</a></li><li><a href="https://doi.org/10.1111/jocd.16206" target="_blank" rel="noopener noreferrer">Tawanwongsri y Vachiramon · Reporte de necrosis, 2024</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 324, 'Exosomas y cuidado de la piel en Rionegro', 'Qué se está estudiando y por qué importa la vía de aplicación. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'Exosomes and Skincare', 'What is being studied and why the route of application matters.', '<p><strong>What is being studied and why the route of application matters.</strong></p>
<p>Exosomes are a type of extracellular vesicle: very small particles that cells release and that can carry signals. Products marketed as exosomes may contain mixtures of different composition and origin. Topical application on intact skin, use on freshly treated skin and injection carry different risks. This page is informational; it does not advertise an unverified route or product. [1–3]</p>', '<h3>Indications</h3>
<p>A trial of 28 people studied a specific preparation combined with microneedling for photoaging and found changes in texture, hydration, elasticity and pigmentation. It does not allow the results to be attributed to any exosome or extended to serums on intact skin. No promise is made to treat alopecia, scars or melasma with these products. [1]</p>
<h3>Before your treatment</h3>
<p>Before deciding, ask for the trade name, composition, manufacturer and intended route. Tell us about allergies, herpes, dermatitis, medications and recent procedures. The clinic verifies the regulatory status and the permitted use in Colombia for the specific presentation. [2–4]</p>
<h3>Treatment duration</h3>
<p>There is no universal time or number of sessions. The assessment makes it possible to confirm whether there is an appropriate formulation and, if so, how long its application takes. Research protocols are not equivalent to a clinical recommendation. [1]</p>
<h3>Pain and tolerance</h3>
<p>Application on intact skin does not involve punctures, although it may cause stinging. The pain of needle or laser procedures belongs to the procedure and does not show that the product is working. [3]</p>
<h3>Contraindications and precautions</h3>
<p>Avoid products of unverifiable origin or with ingredients you are allergic to. Postpone if you have an infection, active herpes, a wound or dermatitis in the area. During pregnancy or breastfeeding, the safety of the product is reviewed and the elective procedure is deferred if it has not been established. A cosmetic for intact skin should not, by default, be injected or applied over a compromised skin barrier. [2, 3]</p>
<h3>Aftercare</h3>
<p>After a topical application, follow the product instructions. Stop using it if significant irritation appears. If you have had laser or microneedling, follow the care indicated for that procedure and do not introduce serums on freshly treated skin without medical indication and support for that use. [3]</p>
<h3>Possible side effects</h3>
<p>Stinging, redness or local irritation may occur; long-term safety depends on the formulation and is not well known for all preparations. Cases of necrosis have been published after injection of products marketed as exosomes. If you have blisters, significant pain, discharge or spreading redness, contact us. If you have difficulty breathing, go to the emergency department. [2, 3, 5]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://doi.org/10.1111/jocd.15872" target="_blank" rel="noopener noreferrer">Park et al. · Comparative trial, 2023</a></li><li><a href="https://www.fda.gov/vaccines-blood-biologics/safety-availability-biologics/public-safety-notification-exosome-products" target="_blank" rel="noopener noreferrer">FDA · Safety notification on exosome products</a></li><li><a href="https://www.fda.gov/medical-devices/aesthetic-cosmetic-devices/microneedling-devices" target="_blank" rel="noopener noreferrer">FDA · Microneedling devices and combinations</a></li><li><a href="https://www.invima.gov.co/consulta-registros-sanitarios" target="_blank" rel="noopener noreferrer">INVIMA · Sanitary registration lookup</a></li><li><a href="https://doi.org/10.1111/jocd.16206" target="_blank" rel="noopener noreferrer">Tawanwongsri and Vachiramon · Necrosis report, 2024</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'Exosomes and Skincare in Rionegro', 'What is being studied and why the route of application matters. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'),
(6, 'redtouch-deka-675-nm', 'RedTouch® DEKA 675 nm', 'Láser de diodo fraccionado no ablativo para la calidad de la piel.', 'servicios/REDTOUCH-DEKA-675-NM-RIONEGRO.jpg', '<p><strong>Láser de diodo fraccionado no ablativo para la calidad de la piel.</strong></p>
<p>RedTouch original utiliza luz roja de 675 nm para crear microzonas de calor controlado que favorecen la remodelación del colágeno. El cabezal enfría la superficie cutánea. El protocolo se adapta al fototipo, la zona y el objetivo; los modos publicitados para RedTouch PRO no se atribuyen a este equipo. [1]</p>
<p><em>Imagen oficial de DEKA Italia.</em></p>', '<h3>Indicaciones</h3>
<p>DEKA enumera fotorejuvenecimiento, lesiones pigmentadas benignas, melasma y alopecia. Puede considerarse para líneas finas y textura irregular o para manchas solares diagnosticadas. El melasma puede reaparecer y requiere fotoprotección y seguimiento; la alopecia requiere diagnóstico capilar previo. [1–3]</p>
<h3>Cuidados previos</h3>
<p>Evita broncearte, usa fotoprotección y llega sin maquillaje en la zona. Informa sobre medicamentos fotosensibilizantes, isotretinoína, herpes, láseres o peelings recientes. La médica indicará si debes pausar activos irritantes.</p>
<h3>Duración del tratamiento</h3>
<p>La duración de la cita depende del área, la preparación y el plan individual; se confirma al agendar. Como referencia se han estudiado dos sesiones mensuales en rejuvenecimiento y tres mensuales en melasma. Los resultados son graduales y el plan depende del diagnóstico. [2, 3]</p>
<h3>Dolor y tolerancia</h3>
<p>Puede sentirse calor, hormigueo o pinchazos breves. En un estudio de 35 personas, el dolor promedio fue 1,17 sobre 10. El enfriamiento ayuda; la anestesia tópica se decide individualmente. Durante el láser se usa protección ocular específica. [2]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>Se aplaza ante herpes activo, infección, heridas, dermatitis activa, quemadura solar o embarazo. Informa sobre lactancia, bronceado, tatuajes en la zona, fotosensibilidad, epilepsia fotosensible y medicamentos. Una lesión pigmentada sospechosa debe estudiarse antes de tratarla. [2, 3]</p>
<h3>Cuidados posteriores</h3>
<p>Usa limpiador suave, hidratante y fotoprotector de amplio espectro FPS 50+ cuando la piel lo tolere. Mientras haya irritación evita calor intenso, fricción y exfoliantes; reinicia los activos cuando lo indique la médica. [2, 3]</p>
<h3>Posibles efectos secundarios</h3>
<p>Puede aparecer rojez, calor, sensibilidad o inflamación que suele mejorar en horas o días. También pueden ocurrir ampollas, quemadura y cambios de pigmentación, y con menor frecuencia infección o cicatriz. Consulta si aumenta el dolor o aparecen ampollas; si hay síntomas visuales, busca atención urgente. [2, 3]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://dekalaser.com/es/products/redtouch/" target="_blank" rel="noopener noreferrer">DEKA Italia · RedTouch original</a></li><li><a href="https://doi.org/10.3390/medicina59071245" target="_blank" rel="noopener noreferrer">Medicina · Estudio clínico de rejuvenecimiento, 2023</a></li><li><a href="https://doi.org/10.1111/srt.13434" target="_blank" rel="noopener noreferrer">Coricciati y cols. · Melasma facial, 2023</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>', 1, 1, 1, 0, 1, 515, 'RedTouch® DEKA 675 nm en Rionegro', 'Láser de diodo fraccionado no ablativo para la calidad de la piel. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.', '2026-12-22 09:00:00', '2026-12-22 09:00:00', 'RedTouch® DEKA 675 nm', 'Non-ablative fractional diode laser for skin quality.', '<p><strong>Non-ablative fractional diode laser for skin quality.</strong></p>
<p>The original RedTouch uses 675 nm red light to create microzones of controlled heat that promote collagen remodeling. The handpiece cools the skin surface. The protocol is adapted to the phototype, the area and the goal; the modes advertised for RedTouch PRO are not attributed to this device. [1]</p>
<p><em>Official image from DEKA Italia.</em></p>', '<h3>Indications</h3>
<p>DEKA lists photorejuvenation, benign pigmented lesions, melasma and alopecia. It may be considered for fine lines and uneven texture or for diagnosed sun spots. Melasma can recur and requires sun protection and follow-up; alopecia requires a prior hair diagnosis. [1–3]</p>
<h3>Before your treatment</h3>
<p>Avoid tanning, use sun protection and arrive without makeup on the area. Tell us about photosensitizing medications, isotretinoin, herpes, and recent lasers or peels. The doctor will indicate whether you should pause irritating actives.</p>
<h3>Treatment duration</h3>
<p>The length of the appointment depends on the area, the preparation and the individual plan; it is confirmed when you book. As a reference, two monthly sessions have been studied for rejuvenation and three monthly sessions for melasma. Results are gradual and the plan depends on the diagnosis. [2, 3]</p>
<h3>Pain and tolerance</h3>
<p>You may feel heat, tingling or brief pricks. In a study of 35 people, the average pain was 1.17 out of 10. Cooling helps; topical anesthesia is decided individually. Specific eye protection is worn during the laser. [2]</p>
<h3>Contraindications and precautions</h3>
<p>It is postponed in case of active herpes, infection, wounds, active dermatitis, sunburn or pregnancy. Tell us about breastfeeding, tanning, tattoos in the area, photosensitivity, photosensitive epilepsy and medications. A suspicious pigmented lesion must be studied before it is treated. [2, 3]</p>
<h3>Aftercare</h3>
<p>Use a gentle cleanser, moisturizer and broad-spectrum SPF 50+ sunscreen when your skin tolerates it. While there is irritation, avoid intense heat, friction and exfoliants; restart your actives when the doctor indicates. [2, 3]</p>
<h3>Possible side effects</h3>
<p>Redness, heat, tenderness or swelling may occur and usually improve within hours or days. Blisters, burns and pigmentation changes may also occur and, less frequently, infection or scarring. Contact us if pain increases or blisters appear; if you have visual symptoms, seek urgent care. [2, 3]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://dekalaser.com/es/products/redtouch/" target="_blank" rel="noopener noreferrer">DEKA Italia · Original RedTouch</a></li><li><a href="https://doi.org/10.3390/medicina59071245" target="_blank" rel="noopener noreferrer">Medicina · Clinical study on rejuvenation, 2023</a></li><li><a href="https://doi.org/10.1111/srt.13434" target="_blank" rel="noopener noreferrer">Coricciati et al. · Facial melasma, 2023</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>', 'RedTouch® DEKA 675 nm in Rionegro', 'Non-ablative fractional diode laser for skin quality. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.');

-- Liftera 2.0 ya tenía página: se actualiza con la ficha nueva (misma dirección y misma foto).
-- Solo cambia si conserva el texto original; si ya lo editaste en el panel, no se toca.
UPDATE treatments SET
  title = 'Liftera 2.0 de Asterasys',
  card_title = 'Liftera 2.0 - HIFU',
  card_title_en = 'Liftera 2.0 - HIFU',
  excerpt = 'Ultrasonido focalizado para mejorar la apariencia de la flacidez facial.',
  intro_html = '<p><strong>Ultrasonido focalizado para mejorar la apariencia de la flacidez facial.</strong></p>
<p>Liftera 2.0 (Liftera-A2) concentra ultrasonido en puntos bajo la piel para generar calor localizado y estimular la remodelación del colágeno. La plataforma dispone de aplicadores Line y Pen y cartuchos a distintas profundidades. La médica selecciona la profundidad según la región y el grosor del tejido. [1, 2]</p>',
  body_html = '<h3>Indicaciones</h3>
<p>Se valora en adultos con flacidez leve a moderada en el rostro inferior, el contorno mandibular y zonas seleccionadas del cuello. El cambio esperado es gradual y depende de la anatomía. Si predomina pérdida de volumen o flacidez marcada, puede convenir otra estrategia. [1–3]</p>
<h3>Cuidados previos</h3>
<p>Acude con la piel limpia. Informa sobre rellenos, hilos, implantes, dispositivos electrónicos, cirugías, tratamientos recientes, alergias y medicamentos. Indica si hay herpes, heridas, dermatitis o síntomas neurológicos previos. [2]</p>
<h3>Duración del tratamiento</h3>
<p>Una sesión facial puede programarse alrededor de 45 minutos como referencia orientativa de la clínica; puede variar según la extensión y el plan. El número de sesiones y su intervalo se definen tras valorar tu respuesta. El efecto sobre la firmeza se evalúa en las semanas y meses posteriores.</p>
<h3>Dolor y tolerancia</h3>
<p>Puedes sentir calor, punzadas o sensibilidad profunda. La intensidad varía por zona. Si la molestia es importante, avisa de inmediato al equipo; la necesidad de analgesia o anestesia se valora individualmente. [2, 3]</p>
<h3>Contraindicaciones y precauciones</h3>
<p>El manual del A2 excluye embarazo, herpes, trastornos hemorrágicos, tendencia a queloides y cáncer de piel, e indica no tratar sobre rellenos, implantes mecánicos o dispositivos eléctricos implantados. Se aplaza ante infección o heridas activas. La lactancia, enfermedades autoinmunes, diabetes, epilepsia y dermatitis requieren revisión previa. No se aplica sobre el ojo ni donde la energía pueda alcanzarlo. [2]</p>
<h3>Cuidados posteriores</h3>
<p>Si hay enrojecimiento, evita agua muy caliente, sauna y calor intenso. Usa cuidado suave de la piel y protector solar; evita frotar o masajear si hay sensibilidad. Si te vas a hacer otro tratamiento, confirma con la clínica cuándo conviene programarlo. [2]</p>
<h3>Posibles efectos secundarios</h3>
<p>Puede haber rojez, hinchazón, sensibilidad y moretones. Con menor frecuencia se han descrito hormigueo o adormecimiento, quemaduras o alteraciones nerviosas. Consulta pronto ante dolor creciente, ampollas, pérdida de sensibilidad o asimetría nueva; busca atención urgente ante alteraciones visuales. [2, 3]</p>
<h3>Valoración médica en Rionegro</h3>
<p>Las indicaciones y las zonas dependen de la presentación y de la ficha aplicable en Colombia. La valoración médica confirma si eres candidata o candidato.</p>
<h3>Fuentes</h3>
<ol><li><a href="https://sirexmedica.com/pdfs/folleto_id_164.pdf" target="_blank" rel="noopener noreferrer">Asterasys · Folleto Liftera 2, español</a></li><li><a href="https://entera.med.br/wp-content/uploads/2023/12/AST-Lif-A2-UM-01_Liftera-A2_User_Manual_EN_ver.1.0.0.pdf" target="_blank" rel="noopener noreferrer">Asterasys · Manual de usuario Liftera-A2</a></li><li><a href="https://pubmed.ncbi.nlm.nih.gov/36674277/" target="_blank" rel="noopener noreferrer">Revisión sistemática · Ultrasonido microfocalizado facial</a></li></ol>
<p><em>Elaborado por Dra. Natalia Elejalde · Especialista en Terapéuticas Alternativas y Farmacología Vegetal. Versión 001 · 22 de diciembre de 2026.</em></p>',
  updated_at = '2026-12-22 09:00:00',
  title_en = 'Liftera 2.0 by Asterasys',
  excerpt_en = 'Focused ultrasound to improve the appearance of facial laxity.',
  intro_html_en = '<p><strong>Focused ultrasound to improve the appearance of facial laxity.</strong></p>
<p>Liftera 2.0 (Liftera-A2) concentrates ultrasound at points beneath the skin to generate localized heat and stimulate collagen remodeling. The platform has Line and Pen applicators and cartridges for different depths. The doctor selects the depth according to the region and the tissue thickness. [1, 2]</p>',
  body_html_en = '<h3>Indications</h3>
<p>It is assessed in adults with mild to moderate laxity of the lower face, the jawline and selected areas of the neck. The expected change is gradual and depends on the anatomy. If volume loss or marked laxity predominates, another strategy may be more suitable. [1–3]</p>
<h3>Before your treatment</h3>
<p>Come with clean skin. Tell us about fillers, threads, implants, electronic devices, surgeries, recent treatments, allergies and medications. Let us know if you have herpes, wounds, dermatitis or previous neurological symptoms. [2]</p>
<h3>Treatment duration</h3>
<p>A facial session may be scheduled for around 45 minutes as the clinic’s indicative reference; it may vary according to the extent and the plan. The number of sessions and the interval between them are defined after assessing your response. The effect on firmness is evaluated over the following weeks and months.</p>
<h3>Pain and tolerance</h3>
<p>You may feel heat, stinging or deep tenderness. The intensity varies by area. If the discomfort is significant, tell the team immediately; the need for analgesia or anesthesia is assessed individually. [2, 3]</p>
<h3>Contraindications and precautions</h3>
<p>The A2 manual excludes pregnancy, herpes, bleeding disorders, a tendency to keloids and skin cancer, and indicates not treating over fillers, mechanical implants or implanted electrical devices. It is postponed in case of infection or active wounds. Breastfeeding, autoimmune diseases, diabetes, epilepsy and dermatitis require prior review. It is not applied over the eye or where the energy could reach it. [2]</p>
<h3>Aftercare</h3>
<p>If there is redness, avoid very hot water, saunas and intense heat. Use gentle skincare and sunscreen; avoid rubbing or massaging if there is tenderness. If you are going to have another treatment, check with the clinic when it should be scheduled. [2]</p>
<h3>Possible side effects</h3>
<p>There may be redness, swelling, tenderness and bruising. Less frequently, tingling or numbness, burns or nerve disturbances have been described. Contact us promptly in case of increasing pain, blisters, loss of sensation or new asymmetry; seek urgent care for visual disturbances. [2, 3]</p>
<h3>Medical assessment in Rionegro</h3>
<p>Indications and areas depend on the product presentation and on the labeling applicable in Colombia. The medical assessment confirms whether you are a candidate.</p>
<h3>Sources</h3>
<ol><li><a href="https://sirexmedica.com/pdfs/folleto_id_164.pdf" target="_blank" rel="noopener noreferrer">Asterasys · Liftera 2 brochure, Spanish</a></li><li><a href="https://entera.med.br/wp-content/uploads/2023/12/AST-Lif-A2-UM-01_Liftera-A2_User_Manual_EN_ver.1.0.0.pdf" target="_blank" rel="noopener noreferrer">Asterasys · Liftera-A2 user manual</a></li><li><a href="https://pubmed.ncbi.nlm.nih.gov/36674277/" target="_blank" rel="noopener noreferrer">Systematic review · Facial microfocused ultrasound</a></li></ol>
<p><em>Prepared by Dr. Natalia Elejalde · Specialist in Alternative Therapeutics and Plant Pharmacology. Version 001 · December 22, 2026.</em></p>',
  seo_title = 'Liftera 2.0 de Asterasys (HIFU) en Rionegro',
  seo_title_en = 'Liftera 2.0 by Asterasys (HIFU) in Rionegro',
  meta_description = 'Ultrasonido focalizado para mejorar la apariencia de la flacidez facial. Indicaciones, cuidados, precauciones y fuentes. Valoración en Rionegro con la Dra. Natalia Elejalde.',
  meta_description_en = 'Focused ultrasound to improve the appearance of facial laxity. Indications, care, precautions and sources. Assessment in Rionegro, Colombia, with Dr. Natalia Elejalde.'
WHERE slug = 'liftera-2-hifu' AND body_html LIKE '<h3>Qué es el procedimiento</h3>%';

-- =====================================================================
--  Tienda: valores de los procedimientos 2026 y Tarjeta VIP
-- =====================================================================
INSERT IGNORE INTO product_categories (name, name_en, slug, description, description_en, image, sort_order, is_active) VALUES
('Tratamientos faciales', 'Facial treatments', 'tratamientos-faciales', 'Limpieza, hidratación y protocolos para el cuidado de tu piel, por sesión o en paquete.', 'Cleansing, hydration and skincare protocols, per session or as a package.', '2025/01/SKIN-LUMIONOUS-RIONEGRO-683x1024.jpg', 10, 1),
('Inyectables y armonización', 'Injectables and harmonization', 'inyectables-faciales', 'Rellenos, bioestimuladores, toxina botulínica e hilos, con valoración médica previa.', 'Fillers, biostimulators, botulinum toxin and threads, with a prior medical assessment.', '2025/01/ARMONIZACION-FACIAL-RIONEGRO--683x1024.jpg', 11, 1),
('Láser y tecnología', 'Laser and technology', 'laser-y-tecnologia', 'Láser, radiofrecuencia y ultrasonido para piel, manchas, vello y tatuajes.', 'Laser, radiofrequency and ultrasound for skin, spots, hair and tattoos.', '2025/01/TRATAMIENTOS-CON-LASER-DE-CO2-RIONEGRO-1024x683.jpg', 12, 1),
('Tratamientos corporales', 'Body treatments', 'tratamientos-corporales', 'Moldeamiento, celulitis, tonificación y drenaje, por sesión o en paquete.', 'Contouring, cellulite, toning and drainage, per session or as a package.', '2025/01/TRATAMIENTOS-PARA-REDUCCION-Y-MOLDEAMIENTO-CORPORAL-RIONEGRO-2-1024x683.jpg', 13, 1),
('Zona íntima y postparto', 'Intimate area and postpartum', 'zona-intima-y-postparto', 'Tratamientos para la zona íntima y la recuperación después del parto.', 'Treatments for the intimate area and postpartum recovery.', '2025/01/TRATAMIENTOS-REJUVENECIMIENTO-VAGINAL-Y-VULVAR-RIONEGRO-1024x647.jpg', 14, 1),
('Bienestar y medicina integral', 'Wellness and integrative medicine', 'bienestar-y-medicina-integral', 'Sueros, terapia neural, acupuntura y otras terapias.', 'IV drips, neural therapy, acupuncture and other therapies.', '2025/10/SUERO-TERAPIA--1024x683.jpg', 15, 1);

INSERT IGNORE INTO products (category_id, treatment_id, product_type, name, name_en, slug, sku, short_description, short_description_en, description_html, description_html_en, price, manage_stock, image, is_featured, is_active, sort_order, sessions, sale_mode, created_at, updated_at) VALUES
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'peeling'), 'servicio', 'Peeling', 'Peeling', 'peeling', NULL, 'Peeling en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Peeling at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/peeling/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/peeling/">Learn more about this treatment and its care</a></p>', 120000, 0, (SELECT image FROM treatments WHERE slug = 'peeling'), 0, 1, 100, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'limpieza-facial-inpure'), 'servicio', 'Skin Glow Coreano · INPURE', 'Korean Skin Glow · INPURE', 'skin-glow-coreano-inpure', NULL, 'Skin Glow Coreano · INPURE en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Korean Skin Glow · INPURE at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/limpieza-facial-inpure/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/limpieza-facial-inpure/">Learn more about this treatment and its care</a></p>', 384000, 0, (SELECT image FROM treatments WHERE slug = 'limpieza-facial-inpure'), 1, 1, 105, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'mascarillas'), 'servicio', 'Mascarillas', 'Face masks', 'mascarillas', NULL, 'Mascarillas en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Face masks at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/mascarillas/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/mascarillas/">Learn more about this treatment and its care</a></p>', 72000, 0, (SELECT image FROM treatments WHERE slug = 'mascarillas'), 0, 1, 110, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), NULL, 'servicio', 'Nanopore + Spectrum Mask + Peeling', 'Nanopore + Spectrum Mask + Peeling', 'nanopore-spectrum-mask-peeling', NULL, 'Protocolo combinado: 1 sesión de Nanopore, Spectrum Mask y peeling.', 'Combined protocol: 1 session of Nanopore, Spectrum Mask and peeling.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 660000, 0, '2025/01/TRATAMIENTO-PARA-CICATRICES-RIOENGRO-1024x683.jpg', 0, 1, 115, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), NULL, 'servicio', 'Nanopore', 'Nanopore', 'nanopore', NULL, 'Nanopore en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Nanopore at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 546000, 0, '2025/01/TRATAMIENTO-PARA-CICATRICES-RIOENGRO-1024x683.jpg', 0, 1, 120, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-acne'), 'servicio', 'Tratamiento anti-acné', 'Anti-acne treatment', 'tratamiento-anti-acne', NULL, 'Tratamiento anti-acné en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Anti-acne treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-acne/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-acne/">Learn more about this treatment and its care</a></p>', 1066800, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-acne'), 0, 1, 125, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-hiperopigmentacion-o-manchas'), 'servicio', 'Tratamiento despigmentante', 'Depigmenting treatment', 'tratamiento-despigmentante', NULL, 'Tratamiento despigmentante en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Depigmenting treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-hiperopigmentacion-o-manchas/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-hiperopigmentacion-o-manchas/">Learn more about this treatment and its care</a></p>', 1146000, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-hiperopigmentacion-o-manchas'), 0, 1, 130, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-cicatrices'), 'servicio', 'Tratamiento para cicatrices', 'Scar treatment', 'tratamiento-para-cicatrices', NULL, 'Tratamiento para cicatrices en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Scar treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-cicatrices/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-cicatrices/">Learn more about this treatment and its care</a></p>', 970200, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-cicatrices'), 0, 1, 135, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'skin-luminous'), 'servicio', 'Skin Luminous', 'Skin Luminous', 'skin-luminous', NULL, 'Skin Luminous en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Skin Luminous at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/skin-luminous/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/skin-luminous/">Learn more about this treatment and its care</a></p>', 404400, 0, (SELECT image FROM treatments WHERE slug = 'skin-luminous'), 1, 1, 140, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'cuidado-capilar'), (SELECT id FROM treatments WHERE slug = 'tratamiento-para-la-caida-del-pelo'), 'servicio', 'Estimulación capilar', 'Hair stimulation', 'estimulacion-capilar', NULL, 'Estimulación capilar en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Hair stimulation at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-para-la-caida-del-pelo/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-para-la-caida-del-pelo/">Learn more about this treatment and its care</a></p>', 982800, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-para-la-caida-del-pelo'), 1, 1, 145, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), NULL, 'servicio', 'Intradermoterapia básica', 'Basic intradermotherapy', 'intradermoterapia-basica', NULL, 'Intradermoterapia básica en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Basic intradermotherapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 234000, 0, '2025/01/MESOTERAPIA-FACIAL-RIONEGRO-683x1024.jpg', 0, 1, 150, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), NULL, 'servicio', 'Spectrum Mask', 'Spectrum Mask', 'spectrum-mask', NULL, 'Spectrum Mask en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Spectrum Mask at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 222000, 0, '2025/01/SKIN-LUMIONOUS-RIONEGRO-683x1024.jpg', 0, 1, 155, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 'servicio', 'Hidratación facial con ácido hialurónico', 'Facial hydration with hyaluronic acid', 'hidratacion-facial-acido-hialuronico', NULL, 'Hidratación facial con ácido hialurónico en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Facial hydration with hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/acido-hialuronico-rionegro/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/acido-hialuronico-rionegro/">Learn more about this treatment and its care</a></p>', 840000, 0, (SELECT image FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 1, 1, 160, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-para-labios-y-contorno-labial'), 'servicio', 'Corrección de código de barras con ácido hialurónico', 'Lip-line (barcode) correction with hyaluronic acid', 'codigo-de-barras-acido-hialuronico', NULL, 'Corrección de código de barras con ácido hialurónico en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Lip-line (barcode) correction with hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-para-labios-y-contorno-labial/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-para-labios-y-contorno-labial/">Learn more about this treatment and its care</a></p>', 992400, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-para-labios-y-contorno-labial'), 0, 1, 165, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 'servicio', 'Corrección de líneas delgadas perioculares', 'Correction of fine lines around the eyes', 'lineas-delgadas-perioculares', NULL, 'Corrección de líneas delgadas perioculares en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Correction of fine lines around the eyes at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/acido-hialuronico-rionegro/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/acido-hialuronico-rionegro/">Learn more about this treatment and its care</a></p>', 992400, 0, (SELECT image FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 0, 1, 170, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-para-labios-y-contorno-labial'), 'servicio', 'Relleno de labios · ácido hialurónico premium', 'Lip filler · premium hyaluronic acid', 'relleno-de-labios-premium', NULL, 'Relleno de labios · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Lip filler · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-para-labios-y-contorno-labial/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-para-labios-y-contorno-labial/">Learn more about this treatment and its care</a></p>', 1536000, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-para-labios-y-contorno-labial'), 0, 1, 175, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'relleno-de-ojeras'), 'servicio', 'Relleno de ojeras · ácido hialurónico premium', 'Under-eye filler · premium hyaluronic acid', 'relleno-de-ojeras-premium', NULL, 'Relleno de ojeras · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Under-eye filler · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/relleno-de-ojeras/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/relleno-de-ojeras/">Learn more about this treatment and its care</a></p>', 1320000, 0, (SELECT image FROM treatments WHERE slug = 'relleno-de-ojeras'), 0, 1, 180, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 'servicio', 'Relleno de pómulos · ácido hialurónico premium', 'Cheek filler · premium hyaluronic acid', 'relleno-de-pomulos-premium', NULL, 'Relleno de pómulos · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Cheek filler · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/acido-hialuronico-rionegro/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/acido-hialuronico-rionegro/">Learn more about this treatment and its care</a></p>', 1620000, 0, (SELECT image FROM treatments WHERE slug = 'acido-hialuronico-rionegro'), 0, 1, 185, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-menton'), 'servicio', 'Relleno de mentón · ácido hialurónico premium', 'Chin filler · premium hyaluronic acid', 'relleno-de-menton-premium', NULL, 'Relleno de mentón · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Chin filler · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-menton/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-menton/">Learn more about this treatment and its care</a></p>', 1620000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-menton'), 0, 1, 190, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'marcacion-mandibular'), 'servicio', 'Relleno de línea mandibular · ácido hialurónico premium', 'Jawline filler · premium hyaluronic acid', 'relleno-de-linea-mandibular-premium', NULL, 'Relleno de línea mandibular · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Jawline filler · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/marcacion-mandibular/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/marcacion-mandibular/">Learn more about this treatment and its care</a></p>', 1620000, 0, (SELECT image FROM treatments WHERE slug = 'marcacion-mandibular'), 0, 1, 195, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'radiesse'), 'servicio', 'Reborde mandibular con Radiesse®', 'Jawline with Radiesse®', 'reborde-mandibular-radiesse', NULL, 'Reborde mandibular con Radiesse® en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Jawline with Radiesse® at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/radiesse/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/radiesse/">Learn more about this treatment and its care</a></p>', 2280000, 0, (SELECT image FROM treatments WHERE slug = 'radiesse'), 0, 1, 200, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'rejuvenecimiento-facial-con-hilos'), 'servicio', 'Hilos de colágeno', 'Collagen threads', 'hilos-de-colageno', NULL, 'Hilos de colágeno en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Collagen threads at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/rejuvenecimiento-facial-con-hilos/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/rejuvenecimiento-facial-con-hilos/">Learn more about this treatment and its care</a></p>', 3840000, 0, (SELECT image FROM treatments WHERE slug = 'rejuvenecimiento-facial-con-hilos'), 0, 1, 205, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'rinomodelacion'), 'servicio', 'Rinomodelación · ácido hialurónico premium', 'Non-surgical rhinoplasty · premium hyaluronic acid', 'rinomodelacion-premium', NULL, 'Rinomodelación · ácido hialurónico premium en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Non-surgical rhinoplasty · premium hyaluronic acid at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/rinomodelacion/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/rinomodelacion/">Learn more about this treatment and its care</a></p>', 1831200, 0, (SELECT image FROM treatments WHERE slug = 'rinomodelacion'), 0, 1, 210, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'harmonyca-lidocaine'), 'servicio', 'HArmonyCa®', 'HArmonyCa®', 'harmonyca', NULL, 'HArmonyCa® en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'HArmonyCa® at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/harmonyca-lidocaine/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/harmonyca-lidocaine/">Learn more about this treatment and its care</a></p>', 5040000, 0, (SELECT image FROM treatments WHERE slug = 'harmonyca-lidocaine'), 0, 1, 215, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'sculptra'), 'servicio', 'Sculptra®', 'Sculptra®', 'sculptra', NULL, 'Sculptra® en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Sculptra® at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/sculptra/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/sculptra/">Learn more about this treatment and its care</a></p>', 2880000, 0, (SELECT image FROM treatments WHERE slug = 'sculptra'), 0, 1, 220, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'toxina-botulinica-botox'), 'servicio', 'Botox', 'Botox', 'botox', NULL, 'Botox en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Botox at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/toxina-botulinica-botox/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/toxina-botulinica-botox/">Learn more about this treatment and its care</a></p>', 1368000, 0, (SELECT image FROM treatments WHERE slug = 'toxina-botulinica-botox'), 0, 1, 225, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'radiesse'), 'servicio', 'Radiesse®', 'Radiesse®', 'radiesse', NULL, 'Radiesse® en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Radiesse® at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/radiesse/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/radiesse/">Learn more about this treatment and its care</a></p>', 2160000, 0, (SELECT image FROM treatments WHERE slug = 'radiesse'), 0, 1, 230, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-enzimas-recombinandes'), 'servicio', 'Enzimas recombinantes', 'Recombinant enzymes', 'enzimas-recombinantes', NULL, 'Enzimas recombinantes en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Recombinant enzymes at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-enzimas-recombinandes/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-enzimas-recombinandes/">Learn more about this treatment and its care</a></p>', 2247600, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-enzimas-recombinandes'), 0, 1, 235, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), NULL, 'servicio', 'Tratamiento de bolsas en los ojos', 'Under-eye bag treatment', 'tratamiento-de-bolsas-en-los-ojos', NULL, 'Tratamiento de bolsas en los ojos en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Under-eye bag treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 1086000, 0, '2025/01/TRATAMIENTO-PARPADOS-CAIDOS-RIONEGRO-683x1024.jpg', 0, 1, 240, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), NULL, 'servicio', 'Electroporación + ampolla', 'Electroporation + ampoule', 'electroporacion-ampolla', NULL, 'Electroporación + ampolla en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Electroporation + ampoule at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 139200, 0, NULL, 0, 1, 245, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-aranitas-faciales'), 'servicio', 'Spider · arañitas vasculares', 'Spider · spider veins', 'spider-aranitas-vasculares', NULL, 'Para una zona de tamaño media carta o un rostro.', 'For a half-letter-size area or one face.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-aranitas-faciales/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-aranitas-faciales/">Learn more about this treatment and its care</a></p>', 228000, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-aranitas-faciales'), 0, 1, 250, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'bienestar-y-medicina-integral'), NULL, 'servicio', 'Ozonoterapia', 'Ozone therapy', 'ozonoterapia', NULL, 'Ozonoterapia en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Ozone therapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 121200, 0, NULL, 0, 1, 255, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'zona-intima-y-postparto'), (SELECT id FROM treatments WHERE slug = 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima'), 'servicio', 'Despigmentación de zonas delicadas', 'Depigmentation of delicate areas', 'despigmentacion-zonas-delicadas', NULL, 'Íntima, axilas, codos, rodillas, vaginal o entrepierna. El valor es por sesión.', 'Intimate area, underarms, elbows, knees, vaginal area or inner thighs. The price is per session.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima/">Learn more about this treatment and its care</a></p>', 222000, 0, (SELECT image FROM treatments WHERE slug = 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima'), 0, 1, 260, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-aranitas-corporales'), 'servicio', 'Escleroterapia', 'Sclerotherapy', 'escleroterapia', NULL, 'Escleroterapia en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Sclerotherapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-aranitas-corporales/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-aranitas-corporales/">Learn more about this treatment and its care</a></p>', 322800, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-aranitas-corporales'), 0, 1, 265, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'retiro-de-tatuajes'), 'servicio', 'Retiro de tatuajes con láser Q-Switched', 'Tattoo removal with Q-Switched laser', 'retiro-de-tatuajes-laser-q-switched', NULL, 'Retiro de tatuajes con láser Q-Switched en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Tattoo removal with Q-Switched laser at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 253200, 0, (SELECT image FROM treatments WHERE slug = 'retiro-de-tatuajes'), 0, 1, 270, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-hiperopigmentacion-o-manchas'), 'servicio', 'Retiro de manchas faciales con láser Q-Switched / IPL', 'Facial spot removal with Q-Switched laser / IPL', 'retiro-de-manchas-faciales-q-switched-ipl', NULL, 'Retiro de manchas faciales con láser Q-Switched / IPL en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Facial spot removal with Q-Switched laser / IPL at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-hiperopigmentacion-o-manchas/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-hiperopigmentacion-o-manchas/">Learn more about this treatment and its care</a></p>', 253200, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-hiperopigmentacion-o-manchas'), 0, 1, 275, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-aranitas-faciales'), 'servicio', 'Retiro de arañitas faciales con láser KTP', 'Facial spider vein removal with KTP laser', 'retiro-de-aranitas-faciales-laser-ktp', NULL, 'Retiro de arañitas faciales con láser KTP en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Facial spider vein removal with KTP laser at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-aranitas-faciales/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-aranitas-faciales/">Learn more about this treatment and its care</a></p>', 253200, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-aranitas-faciales'), 0, 1, 280, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-parpados-caidos-o-blefarotopsis'), 'servicio', 'Plasmage', 'Plasmage', 'plasmage', NULL, 'Plasmage en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Plasmage at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-parpados-caidos-o-blefarotopsis/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-parpados-caidos-o-blefarotopsis/">Learn more about this treatment and its care</a></p>', 606000, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-parpados-caidos-o-blefarotopsis'), 0, 1, 285, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'retiro-de-lesiones-cutaneas'), 'servicio', 'Xantelasma, lunares y lesiones con Plasmage', 'Xanthelasma, moles and lesions with Plasmage', 'xantelasma-lunares-lesiones-plasmage', NULL, 'Xantelasma, lunares y lesiones con Plasmage en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Xanthelasma, moles and lesions with Plasmage at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/retiro-de-lesiones-cutaneas/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/retiro-de-lesiones-cutaneas/">Learn more about this treatment and its care</a></p>', 228000, 0, (SELECT image FROM treatments WHERE slug = 'retiro-de-lesiones-cutaneas'), 0, 1, 290, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'retiro-de-lesiones-cutaneas'), 'servicio', 'Retiro de queloide de la oreja con Plasmage', 'Ear keloid removal with Plasmage', 'queloide-de-la-oreja-plasmage', NULL, 'Retiro de queloide de la oreja con Plasmage en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Ear keloid removal with Plasmage at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/retiro-de-lesiones-cutaneas/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/retiro-de-lesiones-cutaneas/">Learn more about this treatment and its care</a></p>', 568800, 0, (SELECT image FROM treatments WHERE slug = 'retiro-de-lesiones-cutaneas'), 0, 1, 295, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'bienestar-y-medicina-integral'), (SELECT id FROM treatments WHERE slug = 'terapia-neural'), 'servicio', 'Terapia neural', 'Neural therapy', 'terapia-neural', NULL, 'Terapia neural en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Neural therapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 138000, 0, (SELECT image FROM treatments WHERE slug = 'terapia-neural'), 0, 1, 300, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'bienestar-y-medicina-integral'), NULL, 'servicio', 'Acupuntura', 'Acupuncture', 'acupuntura', NULL, 'Acupuntura en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Acupuncture at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 138000, 0, NULL, 0, 1, 305, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'bienestar-y-medicina-integral'), NULL, 'servicio', 'Auriculoterapia', 'Auriculotherapy', 'auriculoterapia', NULL, 'Auriculoterapia en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Auriculotherapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 138000, 0, NULL, 0, 1, 310, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 'servicio', 'Láser CO2 Cortex · rejuvenecimiento', 'CO2 Cortex laser · rejuvenation', 'laser-co2-rejuvenecimiento', NULL, 'Rejuvenecimiento de rostro, cuello o escote. El valor es por sesión.', 'Rejuvenation of the face, neck or décolletage. The price is per session.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-con-laser-co2/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-con-laser-co2/">Learn more about this treatment and its care</a></p>', 985200, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 0, 1, 315, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 'servicio', 'Láser CO2 Cortex · estrías y cicatrices', 'CO2 Cortex laser · stretch marks and scars', 'laser-co2-estrias-y-cicatrices', NULL, 'Láser CO2 Cortex · estrías y cicatrices en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'CO2 Cortex laser · stretch marks and scars at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-con-laser-co2/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-con-laser-co2/">Learn more about this treatment and its care</a></p>', 2121600, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 0, 1, 320, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 'servicio', 'Láser Erbium Cortex · rejuvenecimiento', 'Erbium Cortex laser · rejuvenation', 'laser-erbium-rejuvenecimiento', NULL, 'Rejuvenecimiento de rostro, cuello, escote o manos.', 'Rejuvenation of the face, neck, décolletage or hands.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-con-laser-co2/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-con-laser-co2/">Learn more about this treatment and its care</a></p>', 1124400, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-con-laser-co2'), 0, 1, 325, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-parpados-caidos-o-blefarotopsis'), 'servicio', 'Blefaroláser', 'Blepharolaser', 'blefarolaser', NULL, 'Blefaroláser en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Blepharolaser at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-parpados-caidos-o-blefarotopsis/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-parpados-caidos-o-blefarotopsis/">Learn more about this treatment and its care</a></p>', 619200, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-parpados-caidos-o-blefarotopsis'), 0, 1, 330, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'laser-diodo-depilacion-alta-potencia'), 'servicio', 'Depilación láser Elysion Pro', 'Elysion Pro laser hair removal', 'depilacion-laser-elysion-pro', NULL, 'Depilación láser Elysion Pro en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Elysion Pro laser hair removal at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/laser-diodo-depilacion-alta-potencia/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/laser-diodo-depilacion-alta-potencia/">Learn more about this treatment and its care</a></p>', 228000, 0, (SELECT image FROM treatments WHERE slug = 'laser-diodo-depilacion-alta-potencia'), 0, 1, 335, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 'servicio', 'Contour Shape', 'Contour Shape', 'contour-shape', NULL, 'Contour Shape en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Contour Shape at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-reduccion-y-moldeamiento-corporal/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-reduccion-y-moldeamiento-corporal/">Learn more about this treatment and its care</a></p>', 217200, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 0, 1, 340, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'postquirurgicos'), 'servicio', 'Presoterapia', 'Pressotherapy', 'presoterapia', NULL, 'Presoterapia en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Pressotherapy at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/postquirurgicos/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/postquirurgicos/">Learn more about this treatment and its care</a></p>', 63600, 0, (SELECT image FROM treatments WHERE slug = 'postquirurgicos'), 0, 1, 345, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'zona-intima-y-postparto'), NULL, 'servicio', 'Tratamiento posparto', 'Postpartum treatment', 'tratamiento-posparto', NULL, 'Tratamiento posparto en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Postpartum treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 377520, 0, '2025/01/POSQUIRURGICOS-RIONEGRO-683x1024.jpg', 0, 1, 350, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-para-celulitis'), 'servicio', 'Tratamiento para celulitis', 'Cellulite treatment', 'tratamiento-para-celulitis', NULL, 'Tratamiento para celulitis en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Cellulite treatment at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-para-celulitis/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-para-celulitis/">Learn more about this treatment and its care</a></p>', 377520, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-para-celulitis'), 0, 1, 355, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-para-gluteos'), 'servicio', 'Glúteos de acero', 'Glutes of steel', 'gluteos-de-acero', NULL, 'Glúteos de acero en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Glutes of steel at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-para-gluteos/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-para-gluteos/">Learn more about this treatment and its care</a></p>', 114000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-para-gluteos'), 0, 1, 360, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 'servicio', 'Cavix', 'Cavix', 'cavix', NULL, 'Cavix en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Cavix at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-reduccion-y-moldeamiento-corporal/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-reduccion-y-moldeamiento-corporal/">Learn more about this treatment and its care</a></p>', 168000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 0, 1, 365, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 'servicio', 'Cristal Ice · criomoldeamiento', 'Cristal Ice · cryocontouring', 'cristal-ice-criomoldeamiento', NULL, 'Cristal Ice · criomoldeamiento en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Cristal Ice · cryocontouring at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-reduccion-y-moldeamiento-corporal/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-reduccion-y-moldeamiento-corporal/">Learn more about this treatment and its care</a></p>', 720000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 0, 1, 370, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 'servicio', 'Contour Pro', 'Contour Pro', 'contour-pro', NULL, 'Contour Pro en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Contour Pro at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-reduccion-y-moldeamiento-corporal/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-reduccion-y-moldeamiento-corporal/">Learn more about this treatment and its care</a></p>', 237600, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 0, 1, 375, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-tonificacion-muscular'), 'servicio', 'Musculptech Neo', 'Musculptech Neo', 'musculptech-neo', NULL, 'Musculptech Neo en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Musculptech Neo at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-tonificacion-muscular/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-tonificacion-muscular/">Learn more about this treatment and its care</a></p>', 235200, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-tonificacion-muscular'), 0, 1, 380, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 'servicio', 'Body Sculpt High Tech', 'Body Sculpt High Tech', 'body-sculpt-high-tech', NULL, 'Body Sculpt High Tech en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Body Sculpt High Tech at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-de-reduccion-y-moldeamiento-corporal/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-de-reduccion-y-moldeamiento-corporal/">Learn more about this treatment and its care</a></p>', 972000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal'), 0, 1, 385, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'armonizacion-facial-2'), 'servicio', 'Protocolo 360 láser Q-Switched', '360 Q-Switched laser protocol', 'protocolo-360-laser-q-switched', NULL, 'Protocolo 360 láser Q-Switched en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', '360 Q-Switched laser protocol at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/armonizacion-facial-2/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/armonizacion-facial-2/">Learn more about this treatment and its care</a></p>', 1262400, 0, (SELECT image FROM treatments WHERE slug = 'armonizacion-facial-2'), 0, 1, 390, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'zona-intima-y-postparto'), (SELECT id FROM treatments WHERE slug = 'tratamiento-de-rejuvenecimiento-vaginal-y-vulvar'), 'servicio', 'Rejuvenecimiento vaginal High Tech · Contour Pro + Cushion Musculptech', 'High Tech vaginal rejuvenation · Contour Pro + Cushion Musculptech', 'rejuvenecimiento-vaginal-high-tech', NULL, 'Rejuvenecimiento vaginal High Tech · Contour Pro + Cushion Musculptech en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'High Tech vaginal rejuvenation · Contour Pro + Cushion Musculptech at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamiento-de-rejuvenecimiento-vaginal-y-vulvar/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamiento-de-rejuvenecimiento-vaginal-y-vulvar/">Learn more about this treatment and its care</a></p>', 505200, 0, (SELECT image FROM treatments WHERE slug = 'tratamiento-de-rejuvenecimiento-vaginal-y-vulvar'), 0, 1, 395, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'bienestar-y-medicina-integral'), (SELECT id FROM treatments WHERE slug = 'sueroterapia'), 'servicio', 'Sueros', 'IV drips', 'sueros', NULL, 'Sueros en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'IV drips at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 315600, 0, (SELECT image FROM treatments WHERE slug = 'sueroterapia'), 0, 1, 400, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 'servicio', 'EndyMed Intensif', 'EndyMed Intensif', 'endymed-intensif', NULL, 'EndyMed Intensif en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'EndyMed Intensif at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/lifting-facial-no-invasivo/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/lifting-facial-no-invasivo/">Learn more about this treatment and its care</a></p>', 2400000, 0, (SELECT image FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 0, 1, 405, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 'servicio', 'EndyMed FSR', 'EndyMed FSR', 'endymed-fsr', NULL, 'EndyMed FSR en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'EndyMed FSR at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/lifting-facial-no-invasivo/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/lifting-facial-no-invasivo/">Learn more about this treatment and its care</a></p>', 540000, 0, (SELECT image FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 0, 1, 410, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), NULL, 'servicio', 'EndyMed Contouring', 'EndyMed Contouring', 'endymed-contouring', NULL, 'EndyMed Contouring en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'EndyMed Contouring at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 253200, 0, '2025/01/TRATAMIENTOS-PARA-FLACIDEZ-RIONEGRO-683x1024.jpg', 0, 1, 415, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 'servicio', 'Paquetes EndyMed', 'EndyMed packages', 'paquetes-endymed', NULL, 'Paquetes EndyMed en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'EndyMed packages at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/lifting-facial-no-invasivo/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/lifting-facial-no-invasivo/">Learn more about this treatment and its care</a></p>', 456000, 0, (SELECT image FROM treatments WHERE slug = 'lifting-facial-no-invasivo'), 0, 1, 420, 1, 'consultar', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), NULL, 'servicio', 'EndyMed para hiperhidrosis', 'EndyMed for hyperhidrosis', 'endymed-hiperhidrosis', NULL, 'Para la sudoración excesiva. El valor es por sesión.', 'For excessive sweating. The price is per session.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 2400000, 0, NULL, 0, 1, 425, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'mesoterapia-facial'), 'servicio', 'NCTF', 'NCTF', 'nctf', NULL, 'NCTF en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'NCTF at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/mesoterapia-facial/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/mesoterapia-facial/">Learn more about this treatment and its care</a></p>', 758400, 0, (SELECT image FROM treatments WHERE slug = 'mesoterapia-facial'), 0, 1, 430, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'lipo-ai-laserlipolisis'), 'servicio', 'Lipo IA', 'Lipo AI', 'lipo-ia', NULL, 'Lipo IA en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Lipo AI at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/lipo-ai-laserlipolisis/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/lipo-ai-laserlipolisis/">Learn more about this treatment and its care</a></p>', 2880000, 0, (SELECT image FROM treatments WHERE slug = 'lipo-ai-laserlipolisis'), 0, 1, 435, 1, 'consultar', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'laser-lipolisis-rionegro'), 'servicio', 'Endolift IA', 'Endolift AI', 'endolift-ia', NULL, 'Endolift IA en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Endolift AI at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/laser-lipolisis-rionegro/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/laser-lipolisis-rionegro/">Learn more about this treatment and its care</a></p>', 1617071, 0, (SELECT image FROM treatments WHERE slug = 'laser-lipolisis-rionegro'), 0, 1, 440, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), NULL, 'servicio', 'Toro', 'Toro', 'toro', NULL, 'Toro en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Toro at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p>', 600000, 0, NULL, 0, 0, 445, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'liftera-2-hifu'), 'servicio', 'Liftera 2.0', 'Liftera 2.0', 'liftera', NULL, 'Liftera 2.0 en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Liftera 2.0 at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/liftera-2-hifu/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/liftera-2-hifu/">Learn more about this treatment and its care</a></p>', 2880000, 0, (SELECT image FROM treatments WHERE slug = 'liftera-2-hifu'), 0, 1, 450, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-corporales'), (SELECT id FROM treatments WHERE slug = 'tratamientos-para-gluteos'), 'servicio', 'Ácido hialurónico en glúteos', 'Hyaluronic acid for the buttocks', 'acido-hialuronico-en-gluteos', NULL, 'Ácido hialurónico en glúteos en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Hyaluronic acid for the buttocks at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Elige 1 sesión o un paquete y paga en línea.</li><li>Escríbenos por WhatsApp para agendar.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/tratamientos-para-gluteos/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Choose 1 session or a package and pay online.</li><li>Message us on WhatsApp to book.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/tratamientos-para-gluteos/">Learn more about this treatment and its care</a></p>', 2160000, 0, (SELECT image FROM treatments WHERE slug = 'tratamientos-para-gluteos'), 0, 1, 455, 1, 'linea', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'tratamientos-faciales'), (SELECT id FROM treatments WHERE slug = 'exosomas-cuidado-de-la-piel'), 'servicio', 'Exosomas', 'Exosomes', 'exosomas', NULL, 'Exosomas en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'Exosomes at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/exosomas-cuidado-de-la-piel/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/exosomas-cuidado-de-la-piel/">Learn more about this treatment and its care</a></p>', 300000, 0, (SELECT image FROM treatments WHERE slug = 'exosomas-cuidado-de-la-piel'), 0, 1, 460, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'inyectables-faciales'), (SELECT id FROM treatments WHERE slug = 'polinucleotidos-adn-de-salmon'), 'servicio', 'PDRN · ADN de salmón', 'PDRN · Salmon DNA', 'pdrn-adn-de-salmon', NULL, 'PDRN · ADN de salmón en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'PDRN · Salmon DNA at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/polinucleotidos-adn-de-salmon/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/polinucleotidos-adn-de-salmon/">Learn more about this treatment and its care</a></p>', 660000, 0, (SELECT image FROM treatments WHERE slug = 'polinucleotidos-adn-de-salmon'), 0, 1, 465, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
((SELECT id FROM product_categories WHERE slug = 'laser-y-tecnologia'), (SELECT id FROM treatments WHERE slug = 'redtouch-deka-675-nm'), 'servicio', 'RedTouch®', 'RedTouch®', 'redtouch', NULL, 'RedTouch® en el consultorio de Rionegro, con valoración previa de la Dra. Natalia Elejalde.', 'RedTouch® at our Rionegro clinic, with a prior assessment by Dr. Natalia Elejalde.', '<h3>Cómo funciona</h3><ul><li>Escríbenos por WhatsApp y cuéntanos qué necesitas.</li><li>Te confirmamos el valor y agendamos tu valoración.</li><li>Se realiza en el consultorio de Rionegro.</li></ul><h3>Antes de iniciar</h3><p>La Dra. Natalia Elejalde valora tu caso para confirmar que el tratamiento es adecuado para ti. Cuéntale sobre tus enfermedades, alergias, medicamentos, embarazo o lactancia.</p><p><a href="/redtouch-deka-675-nm/">Conoce más sobre este tratamiento y sus cuidados</a></p>', '<h3>How it works</h3><ul><li>Message us on WhatsApp and tell us what you need.</li><li>We confirm the price and book your assessment.</li><li>It is performed at our Rionegro clinic.</li></ul><h3>Before you start</h3><p>Dr. Natalia Elejalde assesses your case to confirm that the treatment is right for you. Tell her about any medical conditions, allergies, medications, pregnancy or breastfeeding.</p><p><a href="/en/redtouch-deka-675-nm/">Learn more about this treatment and its care</a></p>', 960000, 0, (SELECT image FROM treatments WHERE slug = 'redtouch-deka-675-nm'), 0, 1, 470, 1, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00'),
(NULL, NULL, 'servicio', 'Tarjeta VIP', 'VIP Card', 'tarjeta-vip', 'TARJETA-VIP', 'La tarjeta de la Dra. Natalia Elejalde para sus pacientes. Escríbenos y te contamos qué incluye.', 'Dr. Natalia Elejalde’s card for her patients. Message us and we will tell you what it includes.', NULL, NULL, 2398800, 0, 'servicios/TARJETA-VIP.jpg', 0, 1, 90, 0, 'whatsapp', '2026-12-23 09:00:00', '2026-12-23 09:00:00');

-- Opciones y paquetes (4, 6 y 10 sesiones). Solo en los servicios que aún no tienen ninguno.
INSERT IGNORE INTO products (parent_id, option_no, sessions, price, compare_price, product_type, name, name_en, slug, manage_stock, is_active, category_id, treatment_id, image, sort_order, created_at, updated_at)
SELECT p.id, v.no, v.ses, v.precio, v.antes, 'servicio',
       CONCAT(p.name, ' · ', IF(v.ses = 1, '1 sesión', CONCAT(v.ses, ' sesiones'))), CONCAT(p.name_en, ' · ', IF(v.ses = 1, '1 session', CONCAT(v.ses, ' sessions'))),
       CONCAT('v-', p.id, '-', v.no, '-', v.ses), 0, 1, p.category_id, p.treatment_id, p.image, p.sort_order, p.created_at, p.updated_at
FROM (
    SELECT 'peeling' AS slug, 1 AS no, 4 AS ses, 408000 AS precio, 480000 AS antes UNION ALL
    SELECT 'peeling', 1, 6, 576000, 720000 UNION ALL
    SELECT 'peeling', 1, 10, 900000, 1200000 UNION ALL
    SELECT 'peeling', 2, 1, 177600, NULL UNION ALL
    SELECT 'peeling', 2, 4, 603840, 710400 UNION ALL
    SELECT 'peeling', 2, 6, 852480, 1065600 UNION ALL
    SELECT 'peeling', 2, 10, 1332000, 1776000 UNION ALL
    SELECT 'peeling', 3, 1, 264000, NULL UNION ALL
    SELECT 'peeling', 3, 4, 897600, 1056000 UNION ALL
    SELECT 'peeling', 3, 6, 1267200, 1584000 UNION ALL
    SELECT 'peeling', 3, 10, 1980000, 2640000 UNION ALL
    SELECT 'skin-glow-coreano-inpure', 1, 4, 1305600, 1536000 UNION ALL
    SELECT 'skin-glow-coreano-inpure', 1, 6, 1843200, 2304000 UNION ALL
    SELECT 'skin-glow-coreano-inpure', 1, 10, 2880000, 3840000 UNION ALL
    SELECT 'mascarillas', 1, 4, 244800, 288000 UNION ALL
    SELECT 'mascarillas', 1, 6, 345600, 432000 UNION ALL
    SELECT 'mascarillas', 1, 10, 540000, 720000 UNION ALL
    SELECT 'nanopore-spectrum-mask-peeling', 1, 4, 2244000, 2640000 UNION ALL
    SELECT 'nanopore-spectrum-mask-peeling', 1, 6, 3168000, 3960000 UNION ALL
    SELECT 'nanopore-spectrum-mask-peeling', 1, 10, 4950000, 6600000 UNION ALL
    SELECT 'nanopore', 1, 4, 1856400, 2184000 UNION ALL
    SELECT 'nanopore', 1, 6, 2620800, 3276000 UNION ALL
    SELECT 'nanopore', 1, 10, 4095000, 5460000 UNION ALL
    SELECT 'tratamiento-anti-acne', 1, 4, 3627120, 4267200 UNION ALL
    SELECT 'tratamiento-anti-acne', 1, 6, 5120640, 6400800 UNION ALL
    SELECT 'tratamiento-anti-acne', 1, 10, 8001000, 10668000 UNION ALL
    SELECT 'tratamiento-despigmentante', 1, 4, 3896400, 4584000 UNION ALL
    SELECT 'tratamiento-despigmentante', 1, 6, 5500800, 6876000 UNION ALL
    SELECT 'tratamiento-despigmentante', 1, 10, 8595000, 11460000 UNION ALL
    SELECT 'tratamiento-para-cicatrices', 1, 4, 3298680, 3880800 UNION ALL
    SELECT 'tratamiento-para-cicatrices', 1, 6, 4656960, 5821200 UNION ALL
    SELECT 'tratamiento-para-cicatrices', 1, 10, 7276500, 9702000 UNION ALL
    SELECT 'skin-luminous', 1, 4, 1374960, 1617600 UNION ALL
    SELECT 'skin-luminous', 1, 6, 1941120, 2426400 UNION ALL
    SELECT 'skin-luminous', 1, 10, 3033000, 4044000 UNION ALL
    SELECT 'estimulacion-capilar', 1, 4, 3341520, 3931200 UNION ALL
    SELECT 'estimulacion-capilar', 1, 6, 4717440, 5896800 UNION ALL
    SELECT 'estimulacion-capilar', 1, 10, 7371000, 9828000 UNION ALL
    SELECT 'intradermoterapia-basica', 1, 4, 795600, 936000 UNION ALL
    SELECT 'intradermoterapia-basica', 1, 6, 1123200, 1404000 UNION ALL
    SELECT 'intradermoterapia-basica', 1, 10, 1755000, 2340000 UNION ALL
    SELECT 'spectrum-mask', 1, 4, 754800, 888000 UNION ALL
    SELECT 'spectrum-mask', 1, 6, 1065600, 1332000 UNION ALL
    SELECT 'spectrum-mask', 1, 10, 1665000, 2220000 UNION ALL
    SELECT 'hidratacion-facial-acido-hialuronico', 1, 4, 2856000, 3360000 UNION ALL
    SELECT 'hidratacion-facial-acido-hialuronico', 1, 6, 4032000, 5040000 UNION ALL
    SELECT 'hidratacion-facial-acido-hialuronico', 1, 10, 6300000, 8400000 UNION ALL
    SELECT 'codigo-de-barras-acido-hialuronico', 1, 4, 3374160, 3969600 UNION ALL
    SELECT 'codigo-de-barras-acido-hialuronico', 1, 6, 4763520, 5954400 UNION ALL
    SELECT 'codigo-de-barras-acido-hialuronico', 1, 10, 7443000, 9924000 UNION ALL
    SELECT 'lineas-delgadas-perioculares', 1, 4, 3374160, 3969600 UNION ALL
    SELECT 'lineas-delgadas-perioculares', 1, 6, 4763520, 5954400 UNION ALL
    SELECT 'lineas-delgadas-perioculares', 1, 10, 7443000, 9924000 UNION ALL
    SELECT 'relleno-de-labios-premium', 1, 4, 5222400, 6144000 UNION ALL
    SELECT 'relleno-de-labios-premium', 1, 6, 7372800, 9216000 UNION ALL
    SELECT 'relleno-de-labios-premium', 1, 10, 11520000, 15360000 UNION ALL
    SELECT 'relleno-de-ojeras-premium', 1, 4, 4488000, 5280000 UNION ALL
    SELECT 'relleno-de-ojeras-premium', 1, 6, 6336000, 7920000 UNION ALL
    SELECT 'relleno-de-ojeras-premium', 1, 10, 9900000, 13200000 UNION ALL
    SELECT 'relleno-de-pomulos-premium', 1, 4, 5508000, 6480000 UNION ALL
    SELECT 'relleno-de-pomulos-premium', 1, 6, 7776000, 9720000 UNION ALL
    SELECT 'relleno-de-pomulos-premium', 1, 10, 12150000, 16200000 UNION ALL
    SELECT 'relleno-de-menton-premium', 1, 4, 5508000, 6480000 UNION ALL
    SELECT 'relleno-de-menton-premium', 1, 6, 7776000, 9720000 UNION ALL
    SELECT 'relleno-de-menton-premium', 1, 10, 12150000, 16200000 UNION ALL
    SELECT 'relleno-de-linea-mandibular-premium', 1, 4, 5508000, 6480000 UNION ALL
    SELECT 'relleno-de-linea-mandibular-premium', 1, 6, 7776000, 9720000 UNION ALL
    SELECT 'relleno-de-linea-mandibular-premium', 1, 10, 12150000, 16200000 UNION ALL
    SELECT 'reborde-mandibular-radiesse', 1, 4, 7752000, 9120000 UNION ALL
    SELECT 'reborde-mandibular-radiesse', 1, 6, 10944000, 13680000 UNION ALL
    SELECT 'reborde-mandibular-radiesse', 1, 10, 17100000, 22800000 UNION ALL
    SELECT 'hilos-de-colageno', 1, 6, 18432000, 23040000 UNION ALL
    SELECT 'hilos-de-colageno', 2, 1, 2652000, NULL UNION ALL
    SELECT 'hilos-de-colageno', 2, 6, 12729600, 15912000 UNION ALL
    SELECT 'hilos-de-colageno', 3, 1, 1893600, NULL UNION ALL
    SELECT 'hilos-de-colageno', 3, 6, 9089280, 11361600 UNION ALL
    SELECT 'rinomodelacion-premium', 1, 6, 8789760, 10987200 UNION ALL
    SELECT 'harmonyca', 1, 4, 17136000, 20160000 UNION ALL
    SELECT 'harmonyca', 1, 6, 24192000, 30240000 UNION ALL
    SELECT 'harmonyca', 1, 10, 37800000, 50400000 UNION ALL
    SELECT 'sculptra', 1, 6, 13824000, 17280000 UNION ALL
    SELECT 'botox', 1, 6, 6566400, 8208000 UNION ALL
    SELECT 'botox', 2, 1, 1896000, NULL UNION ALL
    SELECT 'botox', 2, 6, 9100800, 11376000 UNION ALL
    SELECT 'botox', 3, 1, 838800, NULL UNION ALL
    SELECT 'botox', 3, 6, 4026240, 5032800 UNION ALL
    SELECT 'botox', 4, 1, 228000, NULL UNION ALL
    SELECT 'botox', 4, 6, 1094400, 1368000 UNION ALL
    SELECT 'botox', 5, 1, 504000, NULL UNION ALL
    SELECT 'botox', 5, 6, 2419200, 3024000 UNION ALL
    SELECT 'botox', 6, 1, 1896000, NULL UNION ALL
    SELECT 'botox', 6, 6, 9100800, 11376000 UNION ALL
    SELECT 'radiesse', 1, 6, 10368000, 12960000 UNION ALL
    SELECT 'enzimas-recombinantes', 1, 4, 7641840, 8990400 UNION ALL
    SELECT 'enzimas-recombinantes', 1, 6, 10788480, 13485600 UNION ALL
    SELECT 'tratamiento-de-bolsas-en-los-ojos', 1, 4, 3692400, 4344000 UNION ALL
    SELECT 'tratamiento-de-bolsas-en-los-ojos', 1, 6, 5212800, 6516000 UNION ALL
    SELECT 'electroporacion-ampolla', 1, 4, 473280, 556800 UNION ALL
    SELECT 'electroporacion-ampolla', 1, 6, 668160, 835200 UNION ALL
    SELECT 'electroporacion-ampolla', 1, 10, 1044000, 1392000 UNION ALL
    SELECT 'spider-aranitas-vasculares', 1, 4, 775200, 912000 UNION ALL
    SELECT 'spider-aranitas-vasculares', 1, 6, 1094400, 1368000 UNION ALL
    SELECT 'spider-aranitas-vasculares', 1, 10, 1710000, 2280000 UNION ALL
    SELECT 'ozonoterapia', 1, 4, 412080, 484800 UNION ALL
    SELECT 'ozonoterapia', 1, 6, 581760, 727200 UNION ALL
    SELECT 'ozonoterapia', 1, 10, 909000, 1212000 UNION ALL
    SELECT 'despigmentacion-zonas-delicadas', 1, 4, 754800, 888000 UNION ALL
    SELECT 'despigmentacion-zonas-delicadas', 1, 6, 1065600, 1332000 UNION ALL
    SELECT 'despigmentacion-zonas-delicadas', 1, 10, 1665000, 2220000 UNION ALL
    SELECT 'escleroterapia', 1, 4, 1097520, 1291200 UNION ALL
    SELECT 'escleroterapia', 1, 6, 1549440, 1936800 UNION ALL
    SELECT 'escleroterapia', 1, 10, 2421000, 3228000 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 1, 4, 860880, 1012800 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 1, 6, 1215360, 1519200 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 1, 10, 1899000, 2532000 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 2, 1, 379200, NULL UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 2, 4, 1289280, 1516800 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 2, 6, 1820160, 2275200 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 2, 10, 2844000, 3792000 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 3, 1, 505200, NULL UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 3, 4, 1717680, 2020800 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 3, 6, 2424960, 3031200 UNION ALL
    SELECT 'retiro-de-tatuajes-laser-q-switched', 3, 10, 3789000, 5052000 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 1, 4, 860880, 1012800 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 1, 6, 1215360, 1519200 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 1, 10, 1899000, 2532000 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 2, 1, 379200, NULL UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 2, 4, 1289280, 1516800 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 2, 6, 1820160, 2275200 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 2, 10, 2844000, 3792000 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 3, 1, 505200, NULL UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 3, 4, 1717680, 2020800 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 3, 6, 2424960, 3031200 UNION ALL
    SELECT 'retiro-de-manchas-faciales-q-switched-ipl', 3, 10, 3789000, 5052000 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 1, 4, 860880, 1012800 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 1, 6, 1215360, 1519200 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 1, 10, 1899000, 2532000 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 2, 1, 379200, NULL UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 2, 4, 1289280, 1516800 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 2, 6, 1820160, 2275200 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 2, 10, 2844000, 3792000 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 3, 1, 505200, NULL UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 3, 4, 1717680, 2020800 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 3, 6, 2424960, 3031200 UNION ALL
    SELECT 'retiro-de-aranitas-faciales-laser-ktp', 3, 10, 3789000, 5052000 UNION ALL
    SELECT 'plasmage', 1, 4, 2060400, 2424000 UNION ALL
    SELECT 'plasmage', 1, 6, 2908800, 3636000 UNION ALL
    SELECT 'plasmage', 1, 10, 4545000, 6060000 UNION ALL
    SELECT 'plasmage', 2, 1, 606000, NULL UNION ALL
    SELECT 'plasmage', 2, 4, 2060400, 2424000 UNION ALL
    SELECT 'plasmage', 2, 6, 2908800, 3636000 UNION ALL
    SELECT 'plasmage', 2, 10, 4545000, 6060000 UNION ALL
    SELECT 'plasmage', 3, 1, 1060800, NULL UNION ALL
    SELECT 'plasmage', 3, 4, 3606720, 4243200 UNION ALL
    SELECT 'plasmage', 3, 6, 5091840, 6364800 UNION ALL
    SELECT 'plasmage', 3, 10, 7956000, 10608000 UNION ALL
    SELECT 'xantelasma-lunares-lesiones-plasmage', 1, 4, 775200, 912000 UNION ALL
    SELECT 'xantelasma-lunares-lesiones-plasmage', 1, 6, 1094400, 1368000 UNION ALL
    SELECT 'xantelasma-lunares-lesiones-plasmage', 1, 10, 1710000, 2280000 UNION ALL
    SELECT 'queloide-de-la-oreja-plasmage', 1, 4, 1933920, 2275200 UNION ALL
    SELECT 'queloide-de-la-oreja-plasmage', 1, 6, 2730240, 3412800 UNION ALL
    SELECT 'queloide-de-la-oreja-plasmage', 1, 10, 4266000, 5688000 UNION ALL
    SELECT 'terapia-neural', 1, 4, 469200, 552000 UNION ALL
    SELECT 'terapia-neural', 1, 6, 662400, 828000 UNION ALL
    SELECT 'terapia-neural', 1, 10, 1035000, 1380000 UNION ALL
    SELECT 'acupuntura', 1, 4, 469200, 552000 UNION ALL
    SELECT 'acupuntura', 1, 6, 662400, 828000 UNION ALL
    SELECT 'acupuntura', 1, 10, 1035000, 1380000 UNION ALL
    SELECT 'auriculoterapia', 1, 4, 469200, 552000 UNION ALL
    SELECT 'auriculoterapia', 1, 6, 662400, 828000 UNION ALL
    SELECT 'auriculoterapia', 1, 10, 1035000, 1380000 UNION ALL
    SELECT 'laser-co2-rejuvenecimiento', 1, 4, 3349680, 3940800 UNION ALL
    SELECT 'laser-co2-rejuvenecimiento', 1, 6, 4728960, 5911200 UNION ALL
    SELECT 'laser-co2-rejuvenecimiento', 1, 10, 7389000, 9852000 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 1, 4, 7213440, 8486400 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 1, 6, 10183680, 12729600 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 1, 10, 15912000, 21216000 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 2, 1, 1440000, NULL UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 2, 4, 4896000, 5760000 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 2, 6, 6912000, 8640000 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 2, 10, 10800000, 14400000 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 3, 1, 985200, NULL UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 3, 4, 3349680, 3940800 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 3, 6, 4728960, 5911200 UNION ALL
    SELECT 'laser-co2-estrias-y-cicatrices', 3, 10, 7389000, 9852000 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 1, 4, 3822960, 4497600 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 1, 6, 5397120, 6746400 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 1, 10, 8433000, 11244000 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 2, 1, 631200, NULL UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 2, 4, 2146080, 2524800 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 2, 6, 3029760, 3787200 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 2, 10, 4734000, 6312000 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 3, 1, 345600, NULL UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 3, 4, 1175040, 1382400 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 3, 6, 1658880, 2073600 UNION ALL
    SELECT 'laser-erbium-rejuvenecimiento', 3, 10, 2592000, 3456000 UNION ALL
    SELECT 'blefarolaser', 1, 4, 2105280, 2476800 UNION ALL
    SELECT 'blefarolaser', 1, 6, 2972160, 3715200 UNION ALL
    SELECT 'blefarolaser', 1, 10, 4644000, 6192000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 1, 4, 775200, 912000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 1, 6, 1094400, 1368000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 1, 10, 1710000, 2280000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 2, 1, 214800, NULL UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 2, 4, 730320, 859200 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 2, 6, 1031040, 1288800 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 2, 10, 1611000, 2148000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 3, 1, 196800, NULL UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 3, 4, 669120, 787200 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 3, 6, 944640, 1180800 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 3, 10, 1476000, 1968000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 4, 1, 152400, NULL UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 4, 4, 518160, 609600 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 4, 6, 731520, 914400 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 4, 10, 1143000, 1524000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 5, 1, 102000, NULL UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 5, 4, 346800, 408000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 5, 6, 489600, 612000 UNION ALL
    SELECT 'depilacion-laser-elysion-pro', 5, 10, 765000, 1020000 UNION ALL
    SELECT 'contour-shape', 1, 4, 738480, 868800 UNION ALL
    SELECT 'contour-shape', 1, 6, 1042560, 1303200 UNION ALL
    SELECT 'contour-shape', 1, 10, 1629000, 2172000 UNION ALL
    SELECT 'contour-shape', 2, 1, 126000, NULL UNION ALL
    SELECT 'contour-shape', 2, 4, 428400, 504000 UNION ALL
    SELECT 'contour-shape', 2, 6, 604800, 756000 UNION ALL
    SELECT 'contour-shape', 2, 10, 945000, 1260000 UNION ALL
    SELECT 'presoterapia', 1, 4, 216240, 254400 UNION ALL
    SELECT 'presoterapia', 1, 6, 305280, 381600 UNION ALL
    SELECT 'presoterapia', 1, 10, 477000, 636000 UNION ALL
    SELECT 'tratamiento-posparto', 1, 4, 1283568, 1510080 UNION ALL
    SELECT 'tratamiento-posparto', 1, 6, 1812096, 2265120 UNION ALL
    SELECT 'tratamiento-posparto', 1, 10, 2831400, 3775200 UNION ALL
    SELECT 'tratamiento-para-celulitis', 1, 4, 1283568, 1510080 UNION ALL
    SELECT 'tratamiento-para-celulitis', 1, 6, 1812096, 2265120 UNION ALL
    SELECT 'tratamiento-para-celulitis', 1, 10, 2831400, 3775200 UNION ALL
    SELECT 'gluteos-de-acero', 1, 4, 387600, 456000 UNION ALL
    SELECT 'gluteos-de-acero', 1, 6, 547200, 684000 UNION ALL
    SELECT 'gluteos-de-acero', 1, 10, 855000, 1140000 UNION ALL
    SELECT 'cavix', 1, 4, 571200, 672000 UNION ALL
    SELECT 'cavix', 1, 6, 806400, 1008000 UNION ALL
    SELECT 'cavix', 1, 10, 1260000, 1680000 UNION ALL
    SELECT 'cristal-ice-criomoldeamiento', 1, 4, 2448000, 2880000 UNION ALL
    SELECT 'cristal-ice-criomoldeamiento', 1, 6, 3456000, 4320000 UNION ALL
    SELECT 'cristal-ice-criomoldeamiento', 1, 10, 5400000, 7200000 UNION ALL
    SELECT 'contour-pro', 1, 4, 807840, 950400 UNION ALL
    SELECT 'contour-pro', 1, 6, 1140480, 1425600 UNION ALL
    SELECT 'contour-pro', 1, 10, 1782000, 2376000 UNION ALL
    SELECT 'contour-pro', 2, 1, 216000, NULL UNION ALL
    SELECT 'contour-pro', 2, 4, 734400, 864000 UNION ALL
    SELECT 'contour-pro', 2, 6, 1036800, 1296000 UNION ALL
    SELECT 'contour-pro', 2, 10, 1620000, 2160000 UNION ALL
    SELECT 'contour-pro', 3, 1, 192000, NULL UNION ALL
    SELECT 'contour-pro', 3, 4, 652800, 768000 UNION ALL
    SELECT 'contour-pro', 3, 6, 921600, 1152000 UNION ALL
    SELECT 'contour-pro', 3, 10, 1440000, 1920000 UNION ALL
    SELECT 'contour-pro', 4, 1, 151200, NULL UNION ALL
    SELECT 'contour-pro', 4, 4, 514080, 604800 UNION ALL
    SELECT 'contour-pro', 4, 6, 725760, 907200 UNION ALL
    SELECT 'contour-pro', 4, 10, 1134000, 1512000 UNION ALL
    SELECT 'musculptech-neo', 1, 4, 799680, 940800 UNION ALL
    SELECT 'musculptech-neo', 1, 6, 1128960, 1411200 UNION ALL
    SELECT 'musculptech-neo', 1, 10, 1764000, 2352000 UNION ALL
    SELECT 'body-sculpt-high-tech', 1, 4, 3304800, 3888000 UNION ALL
    SELECT 'body-sculpt-high-tech', 1, 6, 4665600, 5832000 UNION ALL
    SELECT 'body-sculpt-high-tech', 1, 10, 7290000, 9720000 UNION ALL
    SELECT 'protocolo-360-laser-q-switched', 1, 4, 4292160, 5049600 UNION ALL
    SELECT 'protocolo-360-laser-q-switched', 1, 6, 6059520, 7574400 UNION ALL
    SELECT 'protocolo-360-laser-q-switched', 1, 10, 9468000, 12624000 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 1, 4, 1717680, 2020800 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 1, 6, 2424960, 3031200 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 1, 10, 3789000, 5052000 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 2, 1, 552000, NULL UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 2, 4, 1876800, 2208000 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 2, 6, 2649600, 3312000 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 2, 10, 4140000, 5520000 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 3, 1, 441900, NULL UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 3, 4, 1502460, 1767600 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 3, 6, 2121120, 2651400 UNION ALL
    SELECT 'rejuvenecimiento-vaginal-high-tech', 3, 10, 3314250, 4419000 UNION ALL
    SELECT 'sueros', 1, 4, 1073040, 1262400 UNION ALL
    SELECT 'sueros', 1, 6, 1514880, 1893600 UNION ALL
    SELECT 'sueros', 1, 10, 2367000, 3156000 UNION ALL
    SELECT 'sueros', 2, 1, 202800, NULL UNION ALL
    SELECT 'sueros', 2, 4, 689520, 811200 UNION ALL
    SELECT 'sueros', 2, 6, 973440, 1216800 UNION ALL
    SELECT 'sueros', 2, 10, 1521000, 2028000 UNION ALL
    SELECT 'sueros', 3, 1, 200400, NULL UNION ALL
    SELECT 'sueros', 3, 4, 681360, 801600 UNION ALL
    SELECT 'sueros', 3, 6, 961920, 1202400 UNION ALL
    SELECT 'sueros', 3, 10, 1503000, 2004000 UNION ALL
    SELECT 'sueros', 4, 1, 200400, NULL UNION ALL
    SELECT 'sueros', 4, 4, 681360, 801600 UNION ALL
    SELECT 'sueros', 4, 6, 961920, 1202400 UNION ALL
    SELECT 'sueros', 4, 10, 1503000, 2004000 UNION ALL
    SELECT 'sueros', 5, 1, 253200, NULL UNION ALL
    SELECT 'sueros', 5, 4, 860880, 1012800 UNION ALL
    SELECT 'sueros', 5, 6, 1215360, 1519200 UNION ALL
    SELECT 'sueros', 5, 10, 1899000, 2532000 UNION ALL
    SELECT 'sueros', 6, 1, 315600, NULL UNION ALL
    SELECT 'sueros', 6, 4, 1073040, 1262400 UNION ALL
    SELECT 'sueros', 6, 6, 1514880, 1893600 UNION ALL
    SELECT 'sueros', 6, 10, 2367000, 3156000 UNION ALL
    SELECT 'endymed-intensif', 1, 4, 8160000, 9600000 UNION ALL
    SELECT 'endymed-intensif', 1, 6, 11520000, 14400000 UNION ALL
    SELECT 'endymed-intensif', 1, 10, 18000000, 24000000 UNION ALL
    SELECT 'endymed-fsr', 1, 4, 1836000, 2160000 UNION ALL
    SELECT 'endymed-fsr', 1, 6, 2592000, 3240000 UNION ALL
    SELECT 'endymed-fsr', 1, 10, 4050000, 5400000 UNION ALL
    SELECT 'endymed-contouring', 1, 4, 860880, 1012800 UNION ALL
    SELECT 'endymed-contouring', 1, 6, 1215360, 1519200 UNION ALL
    SELECT 'endymed-contouring', 1, 10, 1899000, 2532000 UNION ALL
    SELECT 'endymed-contouring', 2, 1, 379200, NULL UNION ALL
    SELECT 'endymed-contouring', 2, 4, 1289280, 1516800 UNION ALL
    SELECT 'endymed-contouring', 2, 6, 1820160, 2275200 UNION ALL
    SELECT 'endymed-contouring', 2, 10, 2844000, 3792000 UNION ALL
    SELECT 'paquetes-endymed', 1, 4, 1550400, 1824000 UNION ALL
    SELECT 'paquetes-endymed', 1, 6, 2188800, 2736000 UNION ALL
    SELECT 'paquetes-endymed', 1, 10, 3420000, 4560000 UNION ALL
    SELECT 'paquetes-endymed', 2, 1, 456000, NULL UNION ALL
    SELECT 'paquetes-endymed', 2, 4, 1550400, 1824000 UNION ALL
    SELECT 'paquetes-endymed', 2, 6, 2188800, 2736000 UNION ALL
    SELECT 'paquetes-endymed', 2, 10, 3420000, 4560000 UNION ALL
    SELECT 'paquetes-endymed', 3, 1, 210000, NULL UNION ALL
    SELECT 'paquetes-endymed', 3, 4, 714000, 840000 UNION ALL
    SELECT 'paquetes-endymed', 3, 6, 1008000, 1260000 UNION ALL
    SELECT 'paquetes-endymed', 3, 10, 1575000, 2100000 UNION ALL
    SELECT 'paquetes-endymed', 4, 1, 260400, NULL UNION ALL
    SELECT 'paquetes-endymed', 4, 4, 885360, 1041600 UNION ALL
    SELECT 'paquetes-endymed', 4, 6, 1249920, 1562400 UNION ALL
    SELECT 'paquetes-endymed', 4, 10, 1953000, 2604000 UNION ALL
    SELECT 'paquetes-endymed', 5, 1, 5724000, NULL UNION ALL
    SELECT 'paquetes-endymed', 5, 4, 19461600, 22896000 UNION ALL
    SELECT 'paquetes-endymed', 5, 6, 27475200, 34344000 UNION ALL
    SELECT 'paquetes-endymed', 5, 10, 42930000, 57240000 UNION ALL
    SELECT 'endymed-hiperhidrosis', 1, 4, 8160000, 9600000 UNION ALL
    SELECT 'endymed-hiperhidrosis', 1, 6, 11520000, 14400000 UNION ALL
    SELECT 'endymed-hiperhidrosis', 1, 10, 18000000, 24000000 UNION ALL
    SELECT 'nctf', 1, 4, 2578560, 3033600 UNION ALL
    SELECT 'nctf', 1, 6, 3640320, 4550400 UNION ALL
    SELECT 'nctf', 1, 10, 5688000, 7584000 UNION ALL
    SELECT 'lipo-ia', 1, 4, 9792000, 11520000 UNION ALL
    SELECT 'lipo-ia', 1, 6, 13824000, 17280000 UNION ALL
    SELECT 'lipo-ia', 1, 10, 21600000, 28800000 UNION ALL
    SELECT 'lipo-ia', 2, 1, 111600, NULL UNION ALL
    SELECT 'lipo-ia', 2, 4, 379440, 446400 UNION ALL
    SELECT 'lipo-ia', 2, 6, 535680, 669600 UNION ALL
    SELECT 'lipo-ia', 2, 10, 837000, 1116000 UNION ALL
    SELECT 'lipo-ia', 3, 1, 1447559, NULL UNION ALL
    SELECT 'lipo-ia', 3, 4, 4921700, 5790236 UNION ALL
    SELECT 'lipo-ia', 3, 6, 6948282, 8685354 UNION ALL
    SELECT 'lipo-ia', 3, 10, 10856691, 14475590 UNION ALL
    SELECT 'lipo-ia', 4, 1, 1322280, NULL UNION ALL
    SELECT 'lipo-ia', 4, 4, 4495752, 5289120 UNION ALL
    SELECT 'lipo-ia', 4, 6, 6346944, 7933680 UNION ALL
    SELECT 'lipo-ia', 4, 10, 9917100, 13222800 UNION ALL
    SELECT 'endolift-ia', 1, 4, 5498041, 6468284 UNION ALL
    SELECT 'endolift-ia', 1, 6, 7761940, 9702426 UNION ALL
    SELECT 'endolift-ia', 1, 10, 12128031, 16170710 UNION ALL
    SELECT 'toro', 1, 4, 2040000, 2400000 UNION ALL
    SELECT 'toro', 1, 6, 2880000, 3600000 UNION ALL
    SELECT 'toro', 1, 10, 4500000, 6000000 UNION ALL
    SELECT 'toro', 2, 1, 720000, NULL UNION ALL
    SELECT 'toro', 2, 4, 2448000, 2880000 UNION ALL
    SELECT 'toro', 2, 6, 3456000, 4320000 UNION ALL
    SELECT 'toro', 2, 10, 5400000, 7200000 UNION ALL
    SELECT 'toro', 3, 1, 840000, NULL UNION ALL
    SELECT 'toro', 3, 4, 2856000, 3360000 UNION ALL
    SELECT 'toro', 3, 6, 4032000, 5040000 UNION ALL
    SELECT 'toro', 3, 10, 6300000, 8400000 UNION ALL
    SELECT 'toro', 4, 1, 1020000, NULL UNION ALL
    SELECT 'toro', 4, 4, 3468000, 4080000 UNION ALL
    SELECT 'toro', 4, 6, 4896000, 6120000 UNION ALL
    SELECT 'toro', 4, 10, 7650000, 10200000 UNION ALL
    SELECT 'liftera', 1, 4, 9792000, 11520000 UNION ALL
    SELECT 'liftera', 1, 6, 13824000, 17280000 UNION ALL
    SELECT 'liftera', 1, 10, 21600000, 28800000 UNION ALL
    SELECT 'liftera', 2, 1, 3540000, NULL UNION ALL
    SELECT 'liftera', 2, 4, 12036000, 14160000 UNION ALL
    SELECT 'liftera', 2, 6, 16992000, 21240000 UNION ALL
    SELECT 'liftera', 2, 10, 26550000, 35400000 UNION ALL
    SELECT 'acido-hialuronico-en-gluteos', 1, 4, 7344000, 8640000 UNION ALL
    SELECT 'acido-hialuronico-en-gluteos', 1, 6, 10368000, 12960000 UNION ALL
    SELECT 'acido-hialuronico-en-gluteos', 1, 10, 16200000, 21600000 UNION ALL
    SELECT 'exosomas', 1, 4, 1020000, 1200000 UNION ALL
    SELECT 'exosomas', 1, 6, 1440000, 1800000 UNION ALL
    SELECT 'exosomas', 1, 10, 2250000, 3000000 UNION ALL
    SELECT 'pdrn-adn-de-salmon', 1, 4, 2244000, 2640000 UNION ALL
    SELECT 'pdrn-adn-de-salmon', 1, 6, 3168000, 3960000 UNION ALL
    SELECT 'pdrn-adn-de-salmon', 1, 10, 4950000, 6600000 UNION ALL
    SELECT 'redtouch', 1, 4, 3264000, 3840000 UNION ALL
    SELECT 'redtouch', 1, 6, 4608000, 5760000 UNION ALL
    SELECT 'redtouch', 1, 10, 7200000, 9600000 UNION ALL
    SELECT 'redtouch', 2, 1, 600000, NULL UNION ALL
    SELECT 'redtouch', 2, 4, 2040000, 2400000 UNION ALL
    SELECT 'redtouch', 2, 6, 2880000, 3600000 UNION ALL
    SELECT 'redtouch', 2, 10, 4500000, 6000000 UNION ALL
    SELECT 'redtouch', 3, 1, 600000, NULL UNION ALL
    SELECT 'redtouch', 3, 4, 2040000, 2400000 UNION ALL
    SELECT 'redtouch', 3, 6, 2880000, 3600000 UNION ALL
    SELECT 'redtouch', 3, 10, 4500000, 6000000 UNION ALL
    SELECT 'redtouch', 4, 1, 600000, NULL UNION ALL
    SELECT 'redtouch', 4, 4, 2040000, 2400000 UNION ALL
    SELECT 'redtouch', 4, 6, 2880000, 3600000 UNION ALL
    SELECT 'redtouch', 4, 10, 4500000, 6000000 UNION ALL
    SELECT 'redtouch', 5, 1, 600000, NULL UNION ALL
    SELECT 'redtouch', 5, 4, 2040000, 2400000 UNION ALL
    SELECT 'redtouch', 5, 6, 2880000, 3600000 UNION ALL
    SELECT 'redtouch', 5, 10, 4500000, 6000000
) v JOIN products p ON p.slug = v.slug COLLATE utf8mb4_unicode_ci AND p.parent_id IS NULL AND p.created_at = '2026-12-23 09:00:00'
LEFT JOIN products h ON h.parent_id = p.id
WHERE h.id IS NULL;

-- Los paquetes de EJEMPLO dejan de verse: contradicen los valores reales. Quedan ocultos en el panel, no se borran.
UPDATE products SET is_active = 0, is_featured = 0
WHERE (sku = 'DEMO-PKG-001' AND price = 420000) OR (sku = 'DEMO-PKG-002' AND price = 540000)
   OR (sku = 'DEMO-PKG-003' AND price = 390000) OR (sku = 'DEMO-PKG-004' AND price = 480000);
UPDATE product_categories c SET c.is_active = 0
WHERE c.slug = 'paquetes' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id AND p.is_active = 1);

-- Servicios con varios valores sin decir a qué corresponde cada uno: "Desde" el más bajo y se agenda valoración.
-- La tienda calcula sola el valor más bajo; los demás quedan guardados en el panel.
UPDATE products p JOIN (
    SELECT DISTINCT s.id FROM products s JOIN products v ON v.parent_id = s.id AND v.is_active = 1 AND v.sessions = 1
    WHERE s.parent_id IS NULL AND (COALESCE(v.option_name, '') = '' OR COALESCE(s.option_name, '') = '')
) x ON x.id = p.id
SET p.sale_mode = 'valoracion'
WHERE p.sale_mode IN ('whatsapp', 'consultar');

-- =====================================================================
--  LÍNEA GLOW · PRODUCTOS DE LA DRA. NATALIA ELEJALDE
--  Fuente: etiquetas y tabla de precios entregadas en diciembre de 2026.
--  Precio normal = "Venta regular"; oferta = "Lanzamiento", hasta el 15 de enero de 2027.
--  Existencias iniciales: 190 de cada facial (incluye el labial) y 95 de cada corporal.
--  Glow Radiance va sin precio: la tabla lo calcula para 100 mL y el envase es de 30 mL.
-- =====================================================================
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-facial'), 'fisico', 'Glow Clean · Jabón limpiador facial 100 mL', 'Glow Clean · Facial Cleanser 100 ml', 'glow-clean-jabon-limpiador-facial', 'GLOW-CLEAN', 'Dra. Natalia Elejalde', 'Espuma facial con niacinamida, aloe vera y manzanilla. Limpieza profunda y suavidad para tu piel.', 'Foaming cleanser with niacinamide, aloe vera and chamomile. Deep cleansing and softness for your skin.', '<p>Limpiador facial en espuma que retira la suciedad, el sudor, el exceso de grasa y las partículas del ambiente, y deja la piel suave y fresca. El cepillo del envase ayuda a distribuir la espuma.</p><h3>Beneficios y activos</h3><ul><li>Con niacinamida, ácido kójico y extracto de baba de caracol</li><li>Aloe vera, manzanilla y vitamina E, que ayudan a hidratar y acondicionar la piel</li><li>Libre de parabenos y siliconas</li></ul><h3>Modo de uso</h3><p>Moja el rostro con agua fría. Agita el producto, aplícalo sobre el rostro húmedo, masajea con movimientos circulares hasta formar espuma y enjuaga con abundante agua. Úsalo a diario, mañana y noche.</p><h3>Precauciones</h3><p>Solo para uso externo. En caso de contacto con los ojos, enjuaga con abundante agua. Mantenlo fuera del alcance de niños y mascotas. Suspende su uso si observas alguna reacción desfavorable; si la molestia persiste, consulta a tu médico.</p><h3>Ingredientes</h3><p>WATER, SODIUM LAURETH SULFATE, SODIUM LAURYL SULFATE, POLYQUATERNIUM-7, COCAMIDOPROPYL BETAINE, GLYCERIN, NIACINAMIDE, PEG-40 HYDROGENATED CASTOR OIL, DI-PPG-2 MYRETH-10 ADIPATE, PANTHENOL, SNAIL SECRETION FILTRATE, ALOE BARBADENSIS LEAF EXTRACT, CHAMOMILLA RECUTITA FLOWER EXTRACT, ALLANTOIN, PARFUM, BENZYL ALCOHOL, DISODIUM EDTA, KOJIC ACID, LACTIC ACID, TRIETHANOLAMINE, POTASSIUM SORBATE, SODIUM BENZOATE, BENZOTRIAZOLYL DODECYL P-CRESOL, TOCOPHERYL ACETATE.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia.</p>', '<p>A foaming facial cleanser that removes dirt, sweat, excess oil and environmental particles, leaving skin soft and fresh. The brush on the bottle helps spread the foam.</p><h3>Benefits and key ingredients</h3><ul><li>With niacinamide, kojic acid and snail secretion filtrate</li><li>Aloe vera, chamomile and vitamin E to help hydrate and condition skin</li><li>Free from parabens and silicones</li></ul><h3>How to use</h3><p>Wet your face with cold water. Shake the product, apply it to damp skin, massage in circles until it foams and rinse thoroughly. Use daily, morning and night.</p><h3>Precautions</h3><p>For external use only. In case of contact with the eyes, rinse with plenty of water. Keep out of reach of children and pets. Stop using it if you notice any adverse reaction; if discomfort persists, see your doctor.</p><h3>Ingredients</h3><p>WATER, SODIUM LAURETH SULFATE, SODIUM LAURYL SULFATE, POLYQUATERNIUM-7, COCAMIDOPROPYL BETAINE, GLYCERIN, NIACINAMIDE, PEG-40 HYDROGENATED CASTOR OIL, DI-PPG-2 MYRETH-10 ADIPATE, PANTHENOL, SNAIL SECRETION FILTRATE, ALOE BARBADENSIS LEAF EXTRACT, CHAMOMILLA RECUTITA FLOWER EXTRACT, ALLANTOIN, PARFUM, BENZYL ALCOHOL, DISODIUM EDTA, KOJIC ACID, LACTIC ACID, TRIETHANOLAMINE, POTASSIUM SORBATE, SODIUM BENZOATE, BENZOTRIAZOLYL DODECYL P-CRESOL, TOCOPHERYL ACETATE.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia.</p>', 89900, 79900, '2027-01-15 23:59:59', 160, 1, 190, 'productos/glow-clean-jabon-limpiador-facial.jpg', 1, 1, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-clean-jabon-limpiador-facial' OR x.sku = 'GLOW-CLEAN');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-facial'), 'fisico', 'Glow Mist · Agua de rosas 125 mL', 'Glow Mist · Rose Water 125 ml', 'glow-mist-agua-de-rosas', 'GLOW-MIST', 'Dra. Natalia Elejalde', 'Tónico facial en spray con agua de rosas, niacinamida, glutatión y ácido hialurónico.', 'Facial toner spray with rose water, niacinamide, glutathione and hyaluronic acid.', '<p>Solución facial hidratante e iluminadora que une el agua de rosas con pétalos que liberan niacinamida y glutatión, y un complejo de ácido hialurónico. Deja el rostro fresco y suave.</p><h3>Beneficios y activos</h3><ul><li>Agua de rosas, aloe vera y manzanilla</li><li>Niacinamida y glutatión, para una piel de aspecto más uniforme y luminoso</li><li>Complejo de ácido hialurónico, que hidrata</li></ul><h3>Modo de uso</h3><p>Con el rostro y el cuello limpios, cierra los ojos y rocía el tónico a una distancia de 5 a 10 cm. Da toques suaves con la yema de los dedos. Úsalo en la mañana y en la noche.</p><h3>Precauciones</h3><p>Solo para uso externo. Evita el contacto con los ojos. Si presentas alguna reacción desfavorable, suspende su uso y consulta a un médico. Mantenlo fuera del alcance de niños y mascotas, en un lugar fresco y seco, lejos de la luz solar directa.</p><h3>Ingredientes</h3><p>WATER, ROSA DAMASCENA FLOWER WATER, GLYCERIN, SODIUM PCA, ALOE BARBADENSIS LEAF POLYSACCHARIDES, CHAMOMILLA RECUTITA FLOWER/LEAF/STEM WATER, TOCOPHERYL ACETATE, SODIUM BENZOATE, POTASSIUM SORBATE, PEG-40 HYDROGENATED CASTOR OIL, PROPANEDIOL, HYDROLYZED GLYCOSAMINOGLYCANS, SODIUM HYALURONATE, HYDROLYZED HYALURONIC ACID, HYALURONIC ACID, SODIUM HYALURONATE CROSSPOLYMER, BENZYL ALCOHOL, BUTYLENE GLYCOL, CI 12490, CI 77891, CALCIUM ALGINATE, GELLAN GUM, AGAR, CAPRYLYL GLYCOL, 1,2-HEXANEDIOL, GLUTATHIONE, HYDROGENATED LECITHIN, SODIUM PALMITOYL SARCOSINATE, OLEA EUROPAEA (OLIVE) FRUIT OIL, NIACINAMIDE, PARFUM, DISODIUM EDTA, BENZOTRIAZOLYL DODECYL P-CRESOL, LACTIC ACID, TRIETHANOLAMINE, CI 14720.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia. Notificación Sanitaria: NSOC52259-26CO.</p>', '<p>A hydrating, brightening facial mist that combines rose water with petals that release niacinamide and glutathione, plus a hyaluronic acid complex. Leaves your face fresh and soft.</p><h3>Benefits and key ingredients</h3><ul><li>Rose water, aloe vera and chamomile</li><li>Niacinamide and glutathione for a more even, luminous look</li><li>Hyaluronic acid complex that hydrates</li></ul><h3>How to use</h3><p>With a clean face and neck, close your eyes and spray from 5 to 10 cm away. Pat gently with your fingertips. Use morning and night.</p><h3>Precautions</h3><p>For external use only. Avoid contact with the eyes. If you have an adverse reaction, stop using it and see a doctor. Keep out of reach of children and pets, in a cool, dry place away from direct sunlight.</p><h3>Ingredients</h3><p>WATER, ROSA DAMASCENA FLOWER WATER, GLYCERIN, SODIUM PCA, ALOE BARBADENSIS LEAF POLYSACCHARIDES, CHAMOMILLA RECUTITA FLOWER/LEAF/STEM WATER, TOCOPHERYL ACETATE, SODIUM BENZOATE, POTASSIUM SORBATE, PEG-40 HYDROGENATED CASTOR OIL, PROPANEDIOL, HYDROLYZED GLYCOSAMINOGLYCANS, SODIUM HYALURONATE, HYDROLYZED HYALURONIC ACID, HYALURONIC ACID, SODIUM HYALURONATE CROSSPOLYMER, BENZYL ALCOHOL, BUTYLENE GLYCOL, CI 12490, CI 77891, CALCIUM ALGINATE, GELLAN GUM, AGAR, CAPRYLYL GLYCOL, 1,2-HEXANEDIOL, GLUTATHIONE, HYDROGENATED LECITHIN, SODIUM PALMITOYL SARCOSINATE, OLEA EUROPAEA (OLIVE) FRUIT OIL, NIACINAMIDE, PARFUM, DISODIUM EDTA, BENZOTRIAZOLYL DODECYL P-CRESOL, LACTIC ACID, TRIETHANOLAMINE, CI 14720.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia. Colombian health registration (NSO): NSOC52259-26CO.</p>', 99900, 84900, '2027-01-15 23:59:59', 180, 1, 190, 'productos/glow-mist-agua-de-rosas.jpg', 1, 2, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-mist-agua-de-rosas' OR x.sku = 'GLOW-MIST');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-facial'), 'fisico', 'Glow Essence · Sérum facial PDRN 30 mL', 'Glow Essence · PDRN Facial Serum 30 ml', 'glow-essence-serum-facial-pdrn', 'GLOW-ESSENCE', 'Dra. Natalia Elejalde', 'Sérum de noche con PDRN de salmón, niacinamida encapsulada y multipéptidos.', 'Night serum with salmon PDRN, encapsulated niacinamide and multipeptides.', '<p>Sérum facial de uso nocturno para acompañar tu rutina de cuidado: ayuda a que la piel se vea más firme, uniforme y luminosa.</p><h3>Beneficios y activos</h3><ul><li>PDRN de salmón y multipéptidos</li><li>Niacinamida encapsulada, para un tono de aspecto más uniforme</li><li>Efecto tensor y luminoso</li></ul><h3>Modo de uso</h3><p>Uso nocturno, sobre el rostro limpio.</p><h3>Precauciones</h3><p>Contiene PDRN de salmón. Si eres alérgica(o) al pescado, consúltanos antes de usarlo.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia. Notificación Sanitaria: NSOC49386-26CO.</p>', '<p>A night-time facial serum to round off your skincare routine: it helps skin look firmer, more even and more luminous.</p><h3>Benefits and key ingredients</h3><ul><li>Salmon PDRN and multipeptides</li><li>Encapsulated niacinamide for a more even-looking tone</li><li>Firming, glowing effect</li></ul><h3>How to use</h3><p>Use at night on clean skin.</p><h3>Precautions</h3><p>Contains salmon PDRN. If you are allergic to fish, ask us before using it.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia. Colombian health registration (NSO): NSOC49386-26CO.</p>', 114900, 89900, '2027-01-15 23:59:59', 120, 1, 190, 'productos/glow-essence-serum-pdrn.jpg', 1, 3, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-essence-serum-facial-pdrn' OR x.sku = 'GLOW-ESSENCE');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-facial'), 'fisico', 'Glow Daily · Crema facial con ácido hialurónico 30 mL', 'Glow Daily · Hyaluronic Acid Face Cream 30 ml', 'glow-daily-crema-facial-acido-hialuronico', 'GLOW-DAILY', 'Dra. Natalia Elejalde', 'Hidratante de día y noche con ácido hialurónico, vitamina C, colágeno y centella asiática.', 'Day and night moisturizer with hyaluronic acid, vitamin C, collagen and centella asiatica.', '<p>Crema facial de rápida absorción que hidrata y aporta luminosidad. Ayuda a que la piel se sienta más firme y elástica. También puedes usarla en el contorno de ojos.</p><h3>Beneficios y activos</h3><ul><li>Ácido hialurónico y proteína de arroz</li><li>Vitamina C, colágeno y centella asiática</li><li>Libre de parabenos y no testeada en animales</li></ul><h3>Modo de uso</h3><p>Sobre la piel limpia y seca, aplica una pequeña cantidad en el rostro y el contorno de ojos. Distribuye con toques suaves para favorecer su absorción. Puedes usarla de día y de noche.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia. Notificación Sanitaria: NSOC07099-21CO.</p>', '<p>A fast-absorbing face cream that hydrates and adds luminosity. Helps skin feel firmer and more elastic. You can also use it around the eyes.</p><h3>Benefits and key ingredients</h3><ul><li>Hyaluronic acid and rice protein</li><li>Vitamin C, collagen and centella asiatica</li><li>Paraben-free and not tested on animals</li></ul><h3>How to use</h3><p>On clean, dry skin, apply a small amount to your face and eye area. Pat in gently to help it absorb. Use day or night.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia. Colombian health registration (NSO): NSOC07099-21CO.</p>', 119900, 99900, '2027-01-15 23:59:59', 120, 1, 190, 'productos/glow-daily-crema-facial.jpg', 1, 4, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-daily-crema-facial-acido-hialuronico' OR x.sku = 'GLOW-DAILY');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-facial'), 'fisico', 'Glow Hydra · Humectante para labios 15 g', 'Glow Hydra · Lip Moisturizer 15 g', 'glow-hydra-humectante-para-labios', 'GLOW-HYDRA', 'Dra. Natalia Elejalde', 'Labial hidratante con brillo, con manteca de karité, coco y almendras.', 'Hydrating lip gloss with shea butter, coconut and almond oils.', '<p>Humectante para labios que ayuda a mantenerlos suaves e hidratados, con un acabado brillante.</p><h3>Beneficios y activos</h3><ul><li>Mantequilla de karité</li><li>Aceite de coco y de almendras</li><li>Extracto de caléndula</li></ul><h3>Precauciones</h3><p>Contiene aceite de almendras.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia. Notificación Sanitaria: NSOC16688-22CO.</p>', '<p>A lip moisturizer that helps keep lips soft and hydrated, with a glossy finish.</p><h3>Benefits and key ingredients</h3><ul><li>Shea butter</li><li>Coconut and almond oils</li><li>Calendula extract</li></ul><h3>Precautions</h3><p>Contains almond oil.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia. Colombian health registration (NSO): NSOC16688-22CO.</p>', 64900, 54900, '2027-01-15 23:59:59', 60, 1, 190, 'productos/glow-hydra-humectante-labios.jpg', 1, 5, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-hydra-humectante-para-labios' OR x.sku = 'GLOW-HYDRA');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-corporal'), 'fisico', 'Glow Silk · Mantequilla corporal 300 mL', 'Glow Silk · Body Butter 300 ml', 'glow-silk-mantequilla-corporal', 'GLOW-SILK', 'Dra. Natalia Elejalde', 'Hidratación diaria para la piel seca, con karité, almendras y jojoba.', 'Daily hydration for dry skin, with shea, almond and jojoba.', '<p>Mantequilla corporal que nutre y humecta la piel seca. Se absorbe rápido, deja sensación de limpieza y ayuda a conservar la humedad de la piel.</p><h3>Beneficios y activos</h3><ul><li>Mantequilla de karité, aceite de almendras y aceite de jojoba</li><li>Vitamina E</li><li>Libre de parabenos</li></ul><h3>Modo de uso</h3><p>Aplica de forma abundante y uniforme cada vez que quieras humectar la piel.</p><h3>Precauciones</h3><p>Solo para uso externo. No ingerir. Mantenla fuera del alcance de los niños. Evita el contacto con los ojos; si ocurre, enjuaga con abundante agua fría. Suspende su uso si aparece irritación u otra reacción desfavorable. Contiene aceite de almendras.</p><h3>Ingredientes</h3><p>WATER, BUTYROSPERMUM PARKII BUTTER, PARFUM, GLYCERIN, PROPYLENE GLYCOL, PRUNUS AMYGDALUS DULCIS OIL, SODIUM POLYACRYLATE, CETEARETH-20, CETEARYL ALCOHOL, CETYL ALCOHOL, DICAPRYLYL CARBONATE, TOCOPHERYL ACETATE, ETHYLHEXYL COCOATE, SIMMONDSIA CHINENSIS SEED OIL, PROPYLENE GLYCOL, DIAZOLIDINYL UREA, PPG-3 BENZYL ETHER MYRISTATE, POLYSORBATE 20, IODOPROPYNYL BUTYLCARBAMATE, CI 61585, CI 14720.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia.</p>', '<p>A body butter that nourishes and moisturizes dry skin. It absorbs quickly, feels clean and helps skin retain moisture.</p><h3>Benefits and key ingredients</h3><ul><li>Shea butter, almond oil and jojoba oil</li><li>Vitamin E</li><li>Paraben-free</li></ul><h3>How to use</h3><p>Apply generously and evenly whenever you want to moisturize your skin.</p><h3>Precautions</h3><p>For external use only. Do not ingest. Keep out of reach of children. Avoid contact with the eyes; if it happens, rinse with plenty of cold water. Stop using it if irritation or another adverse reaction appears. Contains almond oil.</p><h3>Ingredients</h3><p>WATER, BUTYROSPERMUM PARKII BUTTER, PARFUM, GLYCERIN, PROPYLENE GLYCOL, PRUNUS AMYGDALUS DULCIS OIL, SODIUM POLYACRYLATE, CETEARETH-20, CETEARYL ALCOHOL, CETYL ALCOHOL, DICAPRYLYL CARBONATE, TOCOPHERYL ACETATE, ETHYLHEXYL COCOATE, SIMMONDSIA CHINENSIS SEED OIL, PROPYLENE GLYCOL, DIAZOLIDINYL UREA, PPG-3 BENZYL ETHER MYRISTATE, POLYSORBATE 20, IODOPROPYNYL BUTYLCARBAMATE, CI 61585, CI 14720.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia.</p>', 69900, 59900, '2027-01-15 23:59:59', 380, 1, 95, 'productos/glow-silk-mantequilla-corporal.jpg', 1, 6, 'linea', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-silk-mantequilla-corporal' OR x.sku = 'GLOW-SILK');
INSERT INTO products (category_id, product_type, name, name_en, slug, sku, brand, short_description, short_description_en, description_html, description_html_en, price, sale_price, sale_ends_at, weight_grams, manage_stock, stock, image, is_active, sort_order, sale_mode, created_at, updated_at)
SELECT (SELECT id FROM product_categories WHERE slug = 'cuidado-corporal'), 'fisico', 'Glow Radiance · Aceite corporal Shimmer 30 mL', 'Glow Radiance · Shimmer Body Oil 30 ml', 'glow-radiance-aceite-corporal-shimmer', 'GLOW-RADIANCE', 'Dra. Natalia Elejalde', 'Aceite corporal con destellos, vitamina E, jojoba y rosa mosqueta.', 'Shimmering body oil with vitamin E, jojoba and rosehip.', '<p>Aceite corporal rosado con destellos que humecta y deja la piel con un acabado luminoso.</p><h3>Beneficios y activos</h3><ul><li>Aceite de jojoba y de rosa mosqueta</li><li>Vitamina E</li><li>Acabado radiante</li></ul><h3>Modo de uso</h3><p>Agita bien antes de usar. Aplica una cantidad moderada sobre la piel limpia y seca, con masajes circulares suaves hasta cubrir de forma pareja. Deja secar unos instantes antes de vestirte. Úsalo a diario o cuando quieras realzar la luminosidad de tu piel.</p><h3>Ingredientes</h3><p>PARAFFINUM LIQUIDUM, HYDROGENATED ETHYLHEXYL OLIVATE, CAPRYLIC/CAPRIC TRIGLYCERIDE, DICAPRYLYL CARBONATE, SIMMONDSIA CHINENSIS SEED OIL, PARFUM, HYDROGENATED OLIVE OIL UNSAPONIFIABLES, ROSA CANINA FRUIT OIL, TOCOPHERYL ACETATE, CAPRYLIC/CAPRIC TRIGLYCERIDE, POLYURETHANE-79, SYNTHETIC FLUORPHLOGOPITE, CALCIUM SODIUM BOROSILICATE, TIN OXIDE, CI 77891, CI 26100, CI 77491, CI 77492.</p><p>Elaborado por Crecel SAS (Medellín, Antioquia) y distribuido por la Dra. Natalia Elejalde. Hecho en Colombia. Notificación Sanitaria: NSOC39645-25CO.</p>', '<p>A rosy, shimmering body oil that moisturizes and leaves skin with a luminous finish.</p><h3>Benefits and key ingredients</h3><ul><li>Jojoba and rosehip oils</li><li>Vitamin E</li><li>Radiant finish</li></ul><h3>How to use</h3><p>Shake well before use. Apply a moderate amount to clean, dry skin with gentle circular massage until evenly covered. Let it dry for a moment before dressing. Use daily or whenever you want extra glow.</p><h3>Ingredients</h3><p>PARAFFINUM LIQUIDUM, HYDROGENATED ETHYLHEXYL OLIVATE, CAPRYLIC/CAPRIC TRIGLYCERIDE, DICAPRYLYL CARBONATE, SIMMONDSIA CHINENSIS SEED OIL, PARFUM, HYDROGENATED OLIVE OIL UNSAPONIFIABLES, ROSA CANINA FRUIT OIL, TOCOPHERYL ACETATE, CAPRYLIC/CAPRIC TRIGLYCERIDE, POLYURETHANE-79, SYNTHETIC FLUORPHLOGOPITE, CALCIUM SODIUM BOROSILICATE, TIN OXIDE, CI 77891, CI 26100, CI 77491, CI 77492.</p><p>Made by Crecel SAS (Medellín, Antioquia) and distributed by Dr. Natalia Elejalde. Made in Colombia. Colombian health registration (NSO): NSOC39645-25CO.</p>', 109900, NULL, NULL, 120, 1, 95, 'productos/glow-radiance-aceite-corporal-shimmer.jpg', 1, 7, 'consultar', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM products x WHERE x.slug = 'glow-radiance-aceite-corporal-shimmer' OR x.sku = 'GLOW-RADIANCE');

-- Si ya habías importado la primera versión de este archivo: existencias y fin del lanzamiento,
-- solo en los productos que nadie ha editado en el panel.
UPDATE products p JOIN product_categories c ON c.id = p.category_id
SET p.manage_stock = 1, p.stock = IF(c.slug = 'cuidado-facial', 190, 95), p.sale_ends_at = IF(p.sale_price IS NULL, NULL, '2027-01-15 23:59:59')
WHERE p.sku LIKE 'GLOW-%' AND p.manage_stock = 0 AND p.stock = 0 AND p.updated_at = p.created_at;

-- Los productos de EJEMPLO (con precios inventados) dejan de verse. Quedan ocultos en el panel, no se borran.
UPDATE products SET is_active = 0, is_featured = 0
WHERE (sku = 'DEMO-FAC-001' AND price = 135000) OR (sku = 'DEMO-FAC-002' AND price = 98000)
   OR (sku = 'DEMO-COR-001' AND price = 120000) OR (sku = 'DEMO-CAP-001' AND price = 85000);
UPDATE product_categories SET is_active = 1 WHERE slug IN ('cuidado-facial', 'cuidado-corporal');
UPDATE product_categories c SET c.is_active = 0
WHERE c.slug = 'cuidado-capilar' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id AND p.is_active = 1);
