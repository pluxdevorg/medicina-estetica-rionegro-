-- =====================================================================
--  ACTUALIZACIÓN: versión en inglés del sitio
--  Úsalo SOLO si ya habías importado schema.sql + seed.sql ANTES de
--  agregar el inglés. En una instalación nueva no hace falta (schema.sql
--  y seed.sql ya lo incluyen).
-- =====================================================================
SET NAMES utf8mb4;

ALTER TABLE treatment_categories ADD COLUMN name_en VARCHAR(150) NULL AFTER name, ADD COLUMN description_en TEXT NULL AFTER description;
ALTER TABLE treatments
  ADD COLUMN title_en VARCHAR(190) NULL AFTER title,
  ADD COLUMN card_title_en VARCHAR(190) NULL AFTER card_title,
  ADD COLUMN excerpt_en TEXT NULL AFTER excerpt,
  ADD COLUMN intro_html_en MEDIUMTEXT NULL AFTER intro_html,
  ADD COLUMN body_html_en MEDIUMTEXT NULL AFTER body_html,
  ADD COLUMN seo_title_en VARCHAR(190) NULL AFTER seo_title,
  ADD COLUMN meta_description_en VARCHAR(300) NULL AFTER meta_description;
ALTER TABLE pages ADD COLUMN title_en VARCHAR(190) NULL AFTER title, ADD COLUMN content_html_en MEDIUMTEXT NULL AFTER content_html, ADD COLUMN meta_description_en VARCHAR(300) NULL AFTER meta_description;
ALTER TABLE team_members ADD COLUMN role_en VARCHAR(150) NULL AFTER role, ADD COLUMN bio_en TEXT NULL AFTER bio;
ALTER TABLE testimonials ADD COLUMN role_en VARCHAR(150) NULL AFTER role, ADD COLUMN content_en TEXT NULL AFTER content;
ALTER TABLE product_categories ADD COLUMN name_en VARCHAR(150) NULL AFTER name, ADD COLUMN description_en TEXT NULL AFTER description;
ALTER TABLE products
  ADD COLUMN name_en VARCHAR(190) NULL AFTER name,
  ADD COLUMN short_description_en TEXT NULL AFTER short_description,
  ADD COLUMN description_html_en MEDIUMTEXT NULL AFTER description_html,
  ADD COLUMN seo_title_en VARCHAR(190) NULL AFTER seo_title,
  ADD COLUMN meta_description_en VARCHAR(300) NULL AFTER meta_description;
ALTER TABLE orders ADD COLUMN lang VARCHAR(5) NOT NULL DEFAULT 'es' AFTER access_token;
ALTER TABLE login_attempts ADD KEY idx_login_attempts_email (email, created_at);

UPDATE treatment_categories SET name_en = 'Facial treatments', description_en = 'Facial harmonization, injectables and facial rejuvenation: rosacea, acne, dark spots and scars.' WHERE id = 1;
UPDATE treatment_categories SET name_en = 'Skin care', description_en = 'Deep cleansing, peels, depigmentation and protocols for healthy, radiant skin.' WHERE id = 2;
UPDATE treatment_categories SET name_en = 'Hair treatments', description_en = 'Prevention and treatment of hair loss and strengthening of the hair fiber.' WHERE id = 3;
UPDATE treatment_categories SET name_en = 'Body treatments', description_en = 'Body contouring and reduction, cellulite, skin laxity, fibrosis, buttocks and muscle toning.' WHERE id = 4;
UPDATE treatment_categories SET name_en = 'Intimate rejuvenation & postpartum', description_en = 'Vaginal and vulvar rejuvenation, urinary incontinence, intimate depigmentation and postpartum recovery.' WHERE id = 5;
UPDATE treatment_categories SET name_en = 'Laser & technology', description_en = 'High-power laser hair removal, CO2 laser, ND YAG, IPL, laser lipolysis and lesion removal.' WHERE id = 6;
UPDATE treatment_categories SET name_en = 'Wellness & integrative medicine', description_en = 'IV therapy, metabolic treatment and neural therapy for your overall well-being.' WHERE id = 7;
UPDATE treatments SET title_en = 'Facial Harmonization', card_title_en = NULL, excerpt_en = 'Facial harmonization is a procedure in which we assess the face as a whole with the goal of improving its symmetry and getting ahead of aging. This comprehensive approach to addressing the signs of…', intro_html_en = '<p>Facial harmonization is a procedure in which we assess the face as a whole with the goal of improving its symmetry and getting ahead of aging. This comprehensive approach to addressing the signs of aging has been shown to deliver more natural results than simple isolated touch-ups.</p>
<p>Facial harmonization ensures an individualized result for each person; each patient''s facial features are taken into account and respected, ensuring a much more natural result. Fillers performed with this technique provide a lifting effect without any kind of surgery, as well as correcting wrinkles and other signs of aging. Results are visible quickly, with minimal side effects and very little discomfort during application.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling</li><li>Redness</li><li>Bruising</li><li>Burning sensation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'armonizacion-facial';
UPDATE treatments SET title_en = 'Botulinum Toxin - Botox', card_title_en = 'Botulinum Toxin - Botox', excerpt_en = 'Its most common use is injection in tiny amounts at strategic points on the face to treat and minimize expression lines and wrinkles. It is also indicated for treating excessive sweating or…', intro_html_en = '<p>Its most common use is injection in tiny amounts at strategic points on the face to treat and minimize expression lines and wrinkles.</p>
<p>It is also indicated for treating excessive sweating (hyperhidrosis) and bruxism.</p>', body_html_en = '<p><strong>TREATMENT FOR FINE WRINKLES</strong></p>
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
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li><li>Itching</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'toxina-botulinica-botox';
UPDATE treatments SET title_en = 'Facial Rejuvenation with Threads', card_title_en = NULL, excerpt_en = 'A non-surgical aesthetic treatment that redefines the facial contour, improves skin firmness, and stimulates collagen production. Absorbable threads create a natural, immediate, and…', intro_html_en = '<p>A non-surgical aesthetic treatment that redefines the facial contour, improves skin firmness, and stimulates collagen production. Absorbable threads create a natural, immediate, and progressive lifting effect, without the need for surgery or long recovery times.</p>', body_html_en = '<p><strong>THREAD LIFT</strong></p>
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
<ul><li>Allergy to suture material</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'rejuvenecimiento-facial-con-hilos';
UPDATE treatments SET title_en = 'Upper Face and Forehead Treatments', card_title_en = 'Forehead Treatments', excerpt_en = 'Aesthetic procedures designed to soften expression lines, lift the eyebrows, and rejuvenate the eye area. Techniques such as botulinum toxin (Botox®), thread lifts, or biostimulation are used…', intro_html_en = '<p>Aesthetic procedures designed to soften expression lines, lift the eyebrows, and rejuvenate the eye area. Techniques such as botulinum toxin (Botox®), thread lifts, or biostimulation are used to achieve a more rested, balanced, and natural look in the upper part of the face.</p>', body_html_en = '<p><strong>BROW THREAD LIFT OR FOXY EYES</strong></p>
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
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-de-tercio-superior-o-frente';
UPDATE treatments SET title_en = 'Droopy Eyelid or Blepharoptosis Treatment', card_title_en = 'Droopy Eyelid Treatment', excerpt_en = 'An aesthetic and functional procedure that corrects drooping of the upper eyelid, improving eye opening and rejuvenating the eye area. It can be performed with non-surgical techniques such as botulinum toxin…', intro_html_en = '<p>An aesthetic and functional procedure that corrects drooping of the upper eyelid, improving eye opening and rejuvenating the eye area. It can be performed with non-surgical techniques such as botulinum toxin or thread lifts, or through surgery (blepharoplasty), depending on the degree of drooping and the patient''s needs.</p>', body_html_en = '<p><strong>CO2 LASER TREATMENT</strong></p>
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
<ul><li>Swelling</li><li>Redness</li><li>Small scabs that disappear within a few days</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-parpados-caidos-o-blefarotopsis';
UPDATE treatments SET title_en = 'Under-Eye Filler', card_title_en = NULL, excerpt_en = 'Under-eye treatment with hyaluronic acid has become an increasingly requested treatment. So-called “sunken” under-eyes, or tear trough hollows, are caused by a loss of volume in the under-eye groove,…', intro_html_en = '<p>Under-eye treatment with hyaluronic acid has become an increasingly requested treatment. So-called “sunken” under-eyes, or tear trough hollows, are caused by a loss of volume in the under-eye groove, which makes the under-eye area more pronounced and gives it a tired appearance.</p>
<p>Hyaluronic acid is a great option for treating sunken under-eyes. The procedure consists of injecting the product into the tear trough area, that is, beneath the dermis and muscle, creating a lifting effect. The injection depth is important, as it prevents visible nodules, achieves an even result, and greatly improves the dark coloring of the under-eye area.</p>
<p>The procedure is reversible. If the patient is not comfortable or happy with the result, a substance that dissolves hyaluronic acid within hours can be applied, returning the area to its initial state without problems or adverse effects.</p>', body_html_en = '<p><strong>INDICATIONS: </strong></p>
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
<ul><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'relleno-de-ojeras';
UPDATE treatments SET title_en = 'Non-Surgical Buccal Fat Reduction', card_title_en = NULL, excerpt_en = 'Chemical buccal fat reduction is a procedure in which localized fat-burning enzymes are used to destroy the adipose tissue located in small areas of the face (cheeks). Enzyme…', intro_html_en = '<p>Chemical buccal fat reduction is a procedure in which localized fat-burning enzymes are used to destroy the adipose tissue located in small areas of the face (cheeks).</p>
<p>Enzyme therapy is a modern method that injects local enzymes such as lipase, collagenase, hyaluronidase, and lyase into the skin and subcutaneous tissue to reduce localized fat, in this case the fat located in the cheeks.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>General discomfort, which can be relieved with nonsteroidal anti-inflammatory drugs (NSAIDs).</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'bichectomia-no-invasiva';
UPDATE treatments SET title_en = 'Non-Surgical Rhinoplasty (Nose Reshaping)', card_title_en = NULL, excerpt_en = 'A non-surgical aesthetic procedure used to correct and improve the shape of the nose by injecting dermal fillers, usually hyaluronic acid-based. Non-surgical rhinoplasty can also…', intro_html_en = '<p>A non-surgical aesthetic procedure used to correct and improve the shape of the nose by injecting dermal fillers, usually hyaluronic acid-based.</p>
<p>Non-surgical rhinoplasty can also be performed with lifting threads, a non-surgical technique that uses threads to improve the shape and structure of the nose. During the medical consultation, the doctor determines whether the patient requires the combined technique.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling and redness</li><li>Bruising</li><li>Whitish areas</li><li>Pain</li><li>Asymmetry or irregularities in the area</li><li>Thread rejection</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'rinomodelacion';
UPDATE treatments SET title_en = 'Lip and Lip Contour Treatment', card_title_en = 'Lip Treatment', excerpt_en = 'An aesthetic procedure that improves the shape, volume, and definition of the lips, as well as the smoothness of the lip contour. Techniques such as hyaluronic acid are used to hydrate, define, and…', intro_html_en = '<p>An aesthetic procedure that improves the shape, volume, and definition of the lips, as well as the smoothness of the lip contour. Techniques such as hyaluronic acid are used to hydrate, define, and correct fine lines, achieving a more youthful, symmetrical, and harmonious appearance.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling</li><li>Bruising</li><li>Pain and tenderness</li><li>Redness</li><li>Lumps</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-para-labios-y-contorno-labial';
UPDATE treatments SET title_en = 'Nasolabial Fold Filler', card_title_en = NULL, excerpt_en = 'The nasolabial fold is the expression line that forms with age on either side of the lips, from the base of the nose to below the mouth. These wrinkles are usually the first to appear due to…', intro_html_en = '<p>The nasolabial fold is the expression line that forms with age on either side of the lips, from the base of the nose to below the mouth. These wrinkles are usually the first to appear due to constant facial movement. For this reason, nasolabial fold filler with hyaluronic acid is recommended for patients aged 35 and older.</p>
<p>Nasolabial fold filler with hyaluronic acid rejuvenates the face and reduces these expression lines, giving the skin greater hydration and firmness for a more youthful look. Filling these folds with hyaluronic acid is a simple anti-wrinkle treatment with natural results that do not alter the patient''s facial expression or face shape.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “lump” for approximately one week.</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'relleno-surco-nasogeniano';
UPDATE treatments SET title_en = 'Chin Treatments', card_title_en = NULL, excerpt_en = 'Aesthetic procedures designed to improve the projection, symmetry, and definition of the chin. They can be performed with hyaluronic acid to add volume and correct asymmetries, or with lifting threads to…', intro_html_en = '<p>Aesthetic procedures designed to improve the projection, symmetry, and definition of the chin. They can be performed with hyaluronic acid to add volume and correct asymmetries, or with lifting threads to firm the area. These treatments help balance the facial profile and bring greater harmony to the face</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling</li><li>Bruising</li><li>Redness</li><li>Pain</li><li>Tenderness</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-de-menton';
UPDATE treatments SET title_en = 'Jawline Contouring', card_title_en = NULL, excerpt_en = 'Full jawline contouring consists of injecting high-density hyaluronic acid with fine needles to achieve a more defined face and a more harmonious, youthful appearance. The amount of hyaluronic…', intro_html_en = '<p>Full jawline contouring consists of injecting high-density hyaluronic acid with fine needles to achieve a more defined face and a more harmonious, youthful appearance. The amount of hyaluronic acid injected will depend on the patient''s needs.</p>', body_html_en = '<p><strong>INDICATIONS: </strong></p>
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
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “lump” for approximately one week.</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'marcacion-mandibular';
UPDATE treatments SET title_en = 'Jowl Treatment (Jawlines)', card_title_en = 'Jawline Treatment', excerpt_en = 'Hyaluronic acid is used to define and improve the jawline and facial contour. This procedure can help create a firmer, more youthful appearance in the chin and…', intro_html_en = '<p>Hyaluronic acid is used to define and improve the jawline and facial contour. This procedure can help create a firmer, more youthful appearance in the chin and jaw area.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling</li><li>Redness</li><li>Tenderness</li><li>Bruising</li><li>Pain</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-jawls-lineas-mandibulares';
UPDATE treatments SET title_en = 'Bruxism Treatment', card_title_en = NULL, excerpt_en = 'Bruxism is an involuntary habit that causes people to clench and tighten their jaw forcefully, grinding their teeth with no functional purpose. Bruxism treatment with…', intro_html_en = '<p>Bruxism is an involuntary habit that causes people to clench and tighten their jaw forcefully, grinding their teeth with no functional purpose.</p>
<p>Bruxism treatment with Botox consists of injecting botulinum toxin into the masseter muscles in order to relax them and eliminate the excessive force they exert every day.</p>
<p>It is an outpatient, minimally invasive treatment. The patient will undergo a comprehensive aesthetic evaluation, in which Dr. Natalia Elejalde will assess the case and estimate how many units of Botox will be needed according to the patient''s needs.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Erythema (redness)</li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-bruxismo';
UPDATE treatments SET title_en = 'Collagen Biostimulators', card_title_en = NULL, excerpt_en = 'These are substances that promote collagen production in the skin. They are commonly used in aesthetic treatments to improve skin elasticity and firmness, as well as to reduce wrinkles and fine lines…', intro_html_en = '<p>These are substances that promote collagen production in the skin. They are commonly used in aesthetic treatments to improve skin elasticity and firmness, as well as to reduce wrinkles and fine lines. These treatments may vary in duration and results.</p>', body_html_en = '<p><strong>Radiesse: </strong>Known as calcium hydroxylapatite, it is a substance found naturally in our body, especially in bones and teeth. It helps improve the appearance of the skin and restore facial volume.</p>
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
<ul><li>Swelling</li><li>Redness </li><li>Pain </li><li>Bruising</li><li>A sensation of hardness </li><li>Allergic reactions</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'bioestimuladores-de-colageno';
UPDATE treatments SET title_en = 'Facial Mesotherapy', card_title_en = NULL, excerpt_en = 'Facial mesotherapy is a non-surgical aesthetic treatment that involves small injections of nourishing substances, vitamins, minerals, and other active ingredients into the middle layer of the…', intro_html_en = '<p>Facial mesotherapy is a non-surgical aesthetic treatment that involves small injections of nourishing substances, vitamins, minerals, and other active ingredients into the middle layer of the facial skin. It brightens and rejuvenates the skin, enhances collagen stimulation, and gives the skin a hydrated appearance in a non-invasive way. </p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Itching</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'mesoterapia-facial';
UPDATE treatments SET title_en = 'Facial Spider Vein Treatment', card_title_en = NULL, excerpt_en = 'A non-invasive aesthetic procedure that removes small visible veins on the face, known as spider veins. Technologies such as vascular laser or intense pulsed light (IPL) are used, acting directly on the…', intro_html_en = '<p>A non-invasive aesthetic procedure that removes small visible veins on the face, known as spider veins. Technologies such as vascular laser or intense pulsed light (IPL) are used, acting directly on the dilated vessels without damaging the surrounding skin. The treatment improves the appearance of the skin, reduces redness, and provides a more even, rejuvenated look.</p>
<p>Treatment for facial spider veins, also known as telangiectasias or dilated capillaries, may vary depending on their severity and cause.</p>', body_html_en = '<p><strong>WITH SPIDER </strong></p>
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
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li><li>Scabbing </li><li>Hyperpigmentation due to improper aftercare</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-aranitas-faciales';
UPDATE treatments SET title_en = 'Non-Invasive Facelift', card_title_en = NULL, excerpt_en = 'This refers to a variety of aesthetic treatments designed to improve the appearance of the face without the need for surgery. These treatments usually focus on tightening the skin, reducing wrinkles, and…', intro_html_en = '<p>This refers to a variety of aesthetic treatments designed to improve the appearance of the face without the need for surgery. These treatments usually focus on tightening the skin, reducing wrinkles, and restoring volume. They may take some time and deliver natural-looking results.</p>', body_html_en = '<p><strong>WITH ENDYMED</strong></p>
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
<ul><li>Small scabs</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'lifting-facial-no-invasivo';
UPDATE treatments SET title_en = 'Recombinant Enzyme Treatment', card_title_en = NULL, excerpt_en = 'Recombinant enzymes are a group of enzymes (hyaluronidase, collagenase, and lipase) that act on tissues to improve areas that need firming, fibrosis removal, or even the removal of…', intro_html_en = '<p>Recombinant enzymes are a group of enzymes (hyaluronidase, collagenase, and lipase) that act on tissues to improve areas that need firming, fibrosis removal, or even the removal of small amounts of fat.</p>
<p>It is a non-invasive, in-office treatment in which the enzymes are administered through injections with very fine needles.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>General discomfort, which can be relieved with nonsteroidal anti-inflammatory drugs (NSAIDs).</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-enzimas-recombinandes';
UPDATE treatments SET title_en = 'Hyaluronic Acid Treatments', card_title_en = NULL, excerpt_en = 'Hyaluronic acid is a great complement for enhancing or strengthening your appearance, as this treatment can be applied to areas that need a touch-up due to changes caused by aging or external factors…', intro_html_en = '<p>Hyaluronic acid is a great complement for enhancing or strengthening your appearance, as this treatment can be applied to areas that need a touch-up due to changes caused by aging or external factors that have significantly affected the skin. In aesthetic medicine, injectable hyaluronic acid is the most widely used treatment to significantly reduce the natural signs of aging, such as wrinkles and expression lines, and to restore volume, while providing hydration and revitalization.</p>', body_html_en = '<p><strong>INDICATIONS: </strong></p>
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
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical.</li><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “bump” for about a week</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'acido-hialuronico-rionegro';
UPDATE treatments SET title_en = 'Double Chin Treatments', card_title_en = NULL, excerpt_en = 'Aesthetic procedures that help reduce excess submental fat and improve skin firmness in the neck and jawline area. Techniques such as enzyme lipolysis,…', intro_html_en = '<p>Aesthetic procedures that help reduce excess submental fat and improve skin firmness in the neck and jawline area. Techniques such as enzyme lipolysis, radiofrequency, focused ultrasound (HIFU), or thread lifts may be used, depending on the patient''s needs. The goal is a more defined, refined, and rejuvenated profile without surgery.</p>', body_html_en = '<p>Treatment to reduce a double chin may vary depending on the cause and severity of the problem. </p>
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
<ul><li>Redness </li><li>Muscle tissue pain </li><li>Itching</li><li>Swelling</li><li>Small bruises</li><li>Numbness in the treated areas</li><li>Burns or frostbite</li><li>Hyperpigmentation or dark spots</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamietos-de-papada';
UPDATE treatments SET title_en = 'Neck Treatments', card_title_en = NULL, excerpt_en = 'Aesthetic procedures that improve the firmness, texture, and appearance of the skin on the neck. Techniques such as radiofrequency, focused ultrasound (HIFU), biostimulation with regenerative factors, thread…', intro_html_en = '<p>Aesthetic procedures that improve the firmness, texture, and appearance of the skin on the neck. Techniques such as radiofrequency, focused ultrasound (HIFU), biostimulation with regenerative factors, thread lifts, or hyaluronic acid fillers are used, depending on the patient''s needs. The goal is to reduce skin laxity, soften horizontal lines, and achieve a more refined, rejuvenated neck.</p>', body_html_en = '<p>There are several treatments to improve the appearance and contour of the neck, depending on specific concerns such as skin laxity, wrinkles, fine lines, and other signs of aging. </p>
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
<ul><li>Some facial asymmetry may occur, since the face itself is naturally asymmetrical. </li><li>Erythema (redness)</li><li>Pruritus (itching) </li><li>Ecchymosis (bruising)</li><li>Edema (swelling)</li><li>Pain at the injection site.</li><li>You may notice a small “bump” for about a week</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-cuello';
UPDATE treatments SET title_en = 'Décolletage Treatments', card_title_en = NULL, excerpt_en = 'Aesthetic procedures that improve the texture, firmness, and appearance of the skin in the décolletage area. Techniques such as biostimulation with regenerative factors, hyaluronic acid, laser, intense pulsed…', intro_html_en = '<p>Aesthetic procedures that improve the texture, firmness, and appearance of the skin in the décolletage area. Techniques such as biostimulation with regenerative factors, hyaluronic acid, laser, intense pulsed light (IPL), and radiofrequency are used to help reduce fine wrinkles, sun spots, and skin laxity. The result is brighter, more even, youthful-looking skin.</p>', body_html_en = '<p>The décolletage is a very visible and delicate area that can also show signs of aging, such as wrinkles, sun spots, and loss of elasticity.</p>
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
<ul><li>Redness</li><li>Small scabs </li><li>Pain</li><li>Itching</li><li>Swelling</li><li>Post-inflammatory hyperpigmentation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-escote';
UPDATE treatments SET title_en = 'Clean Skin Pro', card_title_en = NULL, excerpt_en = 'A treatment that uses cutting-edge technology to improve the health and appearance of the skin. It is based on techniques and devices designed to cleanse, exfoliate, and rejuvenate the skin.', intro_html_en = '<p>A treatment that uses cutting-edge technology to improve the health and appearance of the skin. It is based on techniques and devices designed to cleanse, exfoliate, and rejuvenate the skin. </p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Peeling</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'clean-skin-pro';
UPDATE treatments SET title_en = 'Peeling', card_title_en = NULL, excerpt_en = 'A peel is an aesthetic treatment that deeply exfoliates the skin to improve its appearance, remove imperfections and stimulate cell regeneration. It can be performed with chemical, mechanical or…', intro_html_en = '<p>A peel is an aesthetic treatment that deeply exfoliates the skin to improve its appearance, remove imperfections and stimulate cell regeneration. It can be performed with chemical, mechanical or natural agents, and there are different types depending on the depth and goal of the treatment.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Inflammation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'peeling';
UPDATE treatments SET title_en = 'Facial Masks', card_title_en = NULL, excerpt_en = 'These are topical treatments applied to the skin of the face to provide specific benefits, depending on their ingredients and formulation.', intro_html_en = '<p>These are topical treatments applied to the skin of the face to provide specific benefits, depending on their ingredients and formulation.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Irritation </li><li>Sensitivity</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'mascarillas';
UPDATE treatments SET title_en = 'Depigmentation of Delicate Areas', card_title_en = 'Depigmentation of Delicate Areas (Elbows, Knees, Inner Thighs, Underarms and Intimate Area)', excerpt_en = 'Depigmentation of delicate areas such as the elbows, knees, inner thighs, underarms and intimate area aims to lighten skin that has darkened due to factors such as friction, hair removal, hormones or genetics, using treatments…', intro_html_en = '<p>Depigmentation of delicate areas such as the elbows, knees, inner thighs, underarms and intimate area aims to lighten skin that has darkened due to factors such as friction, hair removal, hormones or genetics, using safe treatments tailored to each area.</p>', body_html_en = '<p>Treatments to lighten delicate areas may vary depending on the cause of the pigmentation</p>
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
<ul><li>Skin tightness </li><li>Redness </li><li>Itching</li><li>Flaking</li><li>Irritation </li><li>Allergic reactions</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima';
UPDATE treatments SET title_en = 'Skin Lesion Removal', card_title_en = NULL, excerpt_en = 'This procedure is performed with our PLASMAGE device, an aesthetic and dermatological medical device that uses fractional plasma energy for numerous non-surgical treatments. It is a very…', intro_html_en = '<p>This procedure is performed with our PLASMAGE device, an aesthetic and dermatological medical device that uses fractional plasma energy for numerous non-surgical treatments.</p>
<p>It is a very safe treatment that removes skin lesions by working on the epidermis, without reaching the dermal papilla unless the physician deems it necessary.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Minor bruising</li><li>Hyperpigmentation or dark spots</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'retiro-de-lesiones-cutaneas';
UPDATE treatments SET title_en = 'Skin Luminous', card_title_en = NULL, excerpt_en = 'The “Skin Luminous” or “Luminous Face” aesthetic treatment is based on activating five strategic points of the face with hyaluronic acid injections to restore radiance, volume and youthfulness…', intro_html_en = '<p>The “Skin Luminous” or “Luminous Face” aesthetic treatment is based on activating five strategic points of the face with hyaluronic acid injections to restore radiance, volume and youthfulness without surgery.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Redness </li><li>Itching</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'skin-luminous';
UPDATE treatments SET title_en = 'Acne Treatments', card_title_en = NULL, excerpt_en = 'Acne control treatments can range from daily skin care to treatments with different technologies, depending on the severity of the acne.', intro_html_en = '<p>Acne control treatments can range from daily skin care to treatments with different technologies, depending on the severity of the acne.</p>', body_html_en = '<p><strong>COMPLETE ANTI-ACNE THERAPY</strong></p>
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
<ul><li>Redness </li><li>Itching</li><li>A feeling of warmth in the area </li><li>If the patient moves suddenly, a mild burn may occur </li><li>Temporary hyperpigmentation </li><li>Flaking </li><li>Sensitivity to sunlight</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-de-acne';
UPDATE treatments SET title_en = 'Scar Treatments', card_title_en = NULL, excerpt_en = 'Scar treatments aim to improve the appearance of the skin without surgery, using advanced technologies and minimally invasive procedures.', intro_html_en = '<p>Scar treatments aim to improve the appearance of the skin without surgery, using advanced technologies and minimally invasive procedures.</p>', body_html_en = '<p><strong>COMPLETE ACNE SCAR THERAPY </strong></p>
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
<ul><li>Patients on anticoagulant therapy </li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-de-cicatrices';
UPDATE treatments SET title_en = 'Anti-Aging Treatment', card_title_en = NULL, excerpt_en = 'Anti-aging treatment covers a variety of approaches and products designed to reduce the signs of aging and improve the appearance of the skin.', intro_html_en = '<p>Anti-aging treatment covers a variety of approaches and products designed to reduce the signs of aging and improve the appearance of the skin.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Irritation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-antiedad';
UPDATE treatments SET title_en = 'Hyperpigmentation or Dark Spot Treatment', card_title_en = 'Hyperpigmentation Treatment', excerpt_en = 'Hyperpigmentation treatment in aesthetic medicine aims to reduce or eliminate dark spots on the skin using techniques such as chemical peels, laser, microneedling and the use of active…', intro_html_en = '<p>Hyperpigmentation treatment in aesthetic medicine aims to reduce or eliminate dark spots on the skin using techniques such as chemical peels, laser, microneedling and depigmenting active ingredients. These procedures seek to even out skin tone, stimulate cell renewal and improve the overall appearance of the skin, always combined with sun protection and professional follow-up.</p>', body_html_en = '<p><strong>COMPLETE DARK SPOT THERAPY</strong></p>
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
<ul><li>Itching</li><li>Swelling</li><li>Flaking </li><li>Irritation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-hiperopigmentacion-o-manchas';
UPDATE treatments SET title_en = 'Facial Redness or Rosacea Treatment', card_title_en = NULL, excerpt_en = 'Treatment for facial redness or rosacea focuses on reducing redness, visible blood vessels and inflammatory flare-ups using technologies such as vascular laser, intense pulsed light (IPL) and specialized topical…', intro_html_en = '<p>Treatment for facial redness or rosacea focuses on reducing redness, visible blood vessels and inflammatory flare-ups using technologies such as vascular laser, intense pulsed light (IPL) and specialized topical care.</p>', body_html_en = '<p><strong>WITH ENDYMED</strong></p>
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
<ul><li>Redness </li><li>Pain</li><li>Itching</li><li>Hyperpigmentation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-rojez-facial-o-rosacea';
UPDATE treatments SET title_en = 'Preventive Hair Treatment', card_title_en = NULL, excerpt_en = 'A preventive hair treatment focuses on maintaining the health of the scalp and hair to prevent future problems such as hair loss, weakening, or loss of volume. It can be performed…', intro_html_en = '<p>A preventive hair treatment focuses on maintaining the health of the scalp and hair to prevent future problems such as hair loss, weakening, or loss of volume.</p>
<p>It can be performed with a medical prescription or with scalp Nanopore</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
<ul><li>Patients with hair loss </li><li>Patients with weak hair </li><li>Patients with loss of volume</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-preventivo-capilar';
UPDATE treatments SET title_en = 'Hair Loss Treatment', card_title_en = NULL, excerpt_en = 'Hair loss treatment is based on stimulating hair growth, strengthening hair follicles, and slowing alopecia through non-invasive techniques tailored to the cause of the problem.', intro_html_en = '<p>Hair loss treatment is based on stimulating hair growth, strengthening hair follicles, and slowing alopecia through non-invasive techniques tailored to the cause of the problem.</p>', body_html_en = '<p><strong>WITH NANOPORE</strong></p>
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
<ul><li>Redness </li><li>Itching</li><li>Swelling</li><li>Peeling </li><li>Irritation </li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-para-la-caida-del-pelo';
UPDATE treatments SET title_en = 'Cellulite Treatment', card_title_en = NULL, excerpt_en = 'Cellulite treatment aims to reduce the appearance of “orange peel” skin through techniques that improve circulation, stimulate collagen, and eliminate localized fat deposits.', intro_html_en = '<p>Cellulite treatment aims to reduce the appearance of “orange peel” skin through techniques that improve circulation, stimulate collagen, and eliminate localized fat deposits.</p>', body_html_en = '<p><strong>CELLULITE THERAPY (VACUUM THERAPY, PRESSOTHERAPY, AND OZONE THERAPY) </strong></p>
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
<ul><li>Small scabs</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-para-celulitis';
UPDATE treatments SET title_en = 'Skin Laxity Treatments', card_title_en = NULL, excerpt_en = 'In aesthetic medicine, skin laxity treatments aim to restore the skin''s firmness and elasticity through non-invasive techniques that stimulate collagen, improve texture, and redefine contours…', intro_html_en = '<p>In aesthetic medicine, skin laxity treatments aim to restore the skin''s firmness and elasticity through non-invasive techniques that stimulate collagen, improve texture, and redefine body and facial contours.</p>', body_html_en = '<p><strong>WITH ENDYMED</strong></p>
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
<ul><li>Small scabs</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-flacidez';
UPDATE treatments SET title_en = 'Body Reduction and Contouring', card_title_en = 'Body Reduction and Contouring Treatment', excerpt_en = 'In aesthetic medicine, body reduction and contouring treatments are designed to eliminate localized fat, improve your silhouette, and tone the skin without surgery, delivering results…', intro_html_en = '<p>In aesthetic medicine, body reduction and contouring treatments are designed to eliminate localized fat, improve your silhouette, and tone the skin without surgery, delivering visible, progressive results.</p>', body_html_en = '<p><strong>WITH CRISTAL ICE LIPO </strong></p>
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
<ul><li>Small scabs or blisters</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal';
UPDATE treatments SET title_en = 'Fibrosis Treatments', card_title_en = NULL, excerpt_en = 'In aesthetic medicine, fibrosis treatments aim to soften hardened areas of the skin, improve texture, and reduce discomfort caused by buildup of scar tissue, especially after…', intro_html_en = '<p>In aesthetic medicine, fibrosis treatments aim to soften hardened areas of the skin, improve texture, and reduce discomfort caused by buildup of scar tissue, especially after surgeries such as liposuction or abdominoplasty.</p>', body_html_en = '<p><strong>WITH ENZYMES</strong></p>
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
<ul><li>Small scabs or blisters</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-fibrosis';
UPDATE treatments SET title_en = 'Body Spider Vein Treatment', card_title_en = NULL, excerpt_en = 'In aesthetic medicine, body spider vein treatment (telangiectasias) consists of eliminating or reducing the small veins visible on the skin through techniques such as sclerotherapy or vascular laser, improving the…', intro_html_en = '<p>In aesthetic medicine, body spider vein treatment (telangiectasias) consists of eliminating or reducing the small veins visible on the skin through techniques such as sclerotherapy or vascular laser, improving the appearance and health of the legs and other affected areas.</p>', body_html_en = '<p><strong>WITH SPIDER </strong></p>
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
<ul><li>Darkening of the skin </li><li>Allergic reaction </li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-aranitas-corporales';
UPDATE treatments SET title_en = 'Muscle Toning Treatment', card_title_en = NULL, excerpt_en = 'Musculptech is the first and only aesthetic and medical device that combines Focused Electromagnetic emission and High-Intensity Selective Neurostimulation. It combines focused magnetic field technology…', intro_html_en = '<p>Musculptech is the first and only aesthetic and medical device that combines Focused Electromagnetic emission and High-Intensity Selective Neurostimulation.</p>
<p>It combines focused magnetic field technology with selective neurostimulation, which increases muscle fiber by up to 16%, together with bipolar and monopolar radiofrequency, which simultaneously reduces localized fat by 19 to 23%.</p>
<p>The 7-TESLA electromagnetic field passes through the superficial layers of the skin and NON-INVASIVELY interacts with the motor neurons, which then trigger supramaximal muscle contractions, meaning contractions that could not be achieved voluntarily. These contractions build muscle volume, tone, and definition.</p>
<p>This advanced technology produces 30,000 supramaximal contractions in 30-minute sessions, the equivalent of doing 30,000 crunches or squats. This helps increase muscle fiber, thereby correcting abdominal diastasis and toning the muscles of the abdomen, buttocks, legs, and arms.</p>
<p>With this technology, we can treat different areas or muscle groups, such as the arms (biceps, triceps), shoulders, back, abdomen, buttocks, calves, and thighs, as well as postpartum patients.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Mild redness</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-tonificacion-muscular';
UPDATE treatments SET title_en = 'Buttock Treatments', card_title_en = NULL, excerpt_en = 'Buttock treatments in aesthetic medicine are designed to improve shape, firmness, volume and texture without surgery, tailored to each patient''s aesthetic goals.', intro_html_en = '<p>Buttock treatments in aesthetic medicine are designed to improve shape, firmness, volume and texture without surgery, tailored to each patient''s aesthetic goals.</p>', body_html_en = '<p><strong>WITH VACUUM THERAPY</strong></p>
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
<ul><li>Mild redness</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-gluteos';
UPDATE treatments SET title_en = 'Post-Surgical Treatments', card_title_en = NULL, excerpt_en = 'Post-surgical treatments in aesthetic medicine are designed to speed up recovery, reduce discomfort and optimize the results of procedures such as liposuction, abdominoplasty, buttock augmentation…', intro_html_en = '<p>Post-surgical treatments in aesthetic medicine are designed to speed up recovery, reduce discomfort and optimize the results of procedures such as liposuction, abdominoplasty and buttock augmentation, among others.</p>', body_html_en = '<p><strong>WITH CONTOURPRO</strong></p>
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
<ul><li>Sensation of excessive pressure during the session </li><li>Discomfort in the limbs</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'postquirurgicos';
UPDATE treatments SET title_en = 'Urinary Incontinence Treatments', card_title_en = NULL, excerpt_en = 'The Cushion chair of our Musculptech device produces contractions that train the pelvic floor muscles, toning the pelvic floor and improving symptoms such as stress or mixed urinary incontinence…', intro_html_en = '<p>The Cushion chair of our Musculptech device produces contractions that train the pelvic floor muscles, toning the pelvic floor and improving symptoms such as stress or mixed urinary incontinence, vaginal laxity and vaginal pain. This is an outpatient, non-invasive, painless treatment with no side effects.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Mild itching</li><li>Sensation of warmth</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-para-incontinencia-urinaria';
UPDATE treatments SET title_en = 'Vaginal and Vulvar Rejuvenation', card_title_en = NULL, excerpt_en = 'Vaginal and vulvar rejuvenation in aesthetic medicine aims to improve the appearance, function and health of the female intimate area using non-invasive techniques such as laser, radiofrequency or…', intro_html_en = '<p>Vaginal and vulvar rejuvenation in aesthetic medicine aims to improve the appearance, function and health of the female intimate area using non-invasive techniques such as laser, radiofrequency or injections, offering both aesthetic and medical benefits.</p>', body_html_en = '<p><strong>WITH CONTOUR PRO </strong></p>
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
<ul><li>Redness </li><li>Swelling </li><li>A pinkish color in the area exposed to the laser</li><li>Burning sensation </li><li>Small scabs</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-de-rejuvenecimiento-vaginal-y-vulvar';
UPDATE treatments SET title_en = 'Intimate Area Depigmentation', card_title_en = NULL, excerpt_en = 'Intimate area depigmentation in aesthetic medicine is a non-invasive treatment that aims to lighten the skin tone in areas such as the vulva, groin, perianal area or pubis, improving its appearance and evenness…', intro_html_en = '<p>Intimate area depigmentation in aesthetic medicine is a non-invasive treatment that aims to lighten the skin tone in areas such as the vulva, groin, perianal area or pubis, improving its appearance and color uniformity.</p>', body_html_en = '<p><strong>WITH CO2 LASER </strong></p>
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
<ul><li>Tight skin </li><li>Redness </li><li>Itching</li><li>Peeling </li><li>Irritation </li><li>Allergic reactions</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'despigmentacion-de-zona-intima-rionegro';
UPDATE treatments SET title_en = 'Laser Lipolysis and Endolifting', card_title_en = NULL, excerpt_en = 'Laser lipolysis, also known as laser-assisted lipolysis or laser lipo, is a minimally invasive cosmetic procedure designed to remove localized fat deposits and improve body contour…', intro_html_en = '<p>Laser lipolysis, also known as laser-assisted lipolysis or laser lipo, is a minimally invasive cosmetic procedure designed to remove localized fat deposits and improve body contour. It uses laser energy to melt fat before it is removed, firming and tightening the skin.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Edema</li><li>Redness</li><li>Ecchymosis</li><li>Bruising </li><li>Swelling</li><li>Changes in sensation</li></ul>', seo_title_en = NULL, meta_description_en = 'Discover the benefits of Laser Lipolysis in Rionegro and transform your body with this innovative technique.' WHERE slug = 'laser-lipolisis-rionegro';
UPDATE treatments SET title_en = 'Diode Laser: High-Power Hair Removal', card_title_en = NULL, excerpt_en = 'A diode laser hair removal device designed for clinics that want to offer an effective, safe and fast solution for unwanted hair. Its high power, high fluence and ultra-short pulse…', intro_html_en = '<p>This is a diode laser hair removal device designed for clinics that want to offer an effective, safe and fast solution for unwanted hair</p>
<p>Its high power, high fluence and ultra-short pulse (USP) make it possible to deliver treatments suited to each patient all year round. Elysion has been designed to work on all skin and hair phototypes with the same efficacy from the first session to the last.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Hypopigmentation and hyperpigmentation</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'laser-diodo-depilacion-alta-potencia';
UPDATE treatments SET title_en = 'CO2 Laser Treatments', card_title_en = NULL, excerpt_en = 'The CO2 laser is a type of laser used in aesthetic treatments that emits a specific wavelength of light. It allows us to perform a variety of treatments, including facial rejuvenation, scar reduction…', intro_html_en = '<p>The CO2 laser is a type of laser used in aesthetic treatments that emits a specific wavelength of light. It allows us to perform a variety of treatments, including facial rejuvenation, scar reduction and skin texture improvement.</p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Swelling </li><li>Redness </li><li>Scabs</li><li>Peeling </li><li>Dryness </li><li>Sensitivity</li><li>Pain </li><li>Hyperpigmentation or hypopigmentation </li><li>Changes in skin texture</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamientos-con-laser-co2';
UPDATE treatments SET title_en = 'ND YAG Q-Switched Laser', card_title_en = 'ND YAG Laser', excerpt_en = 'This is a neodymium laser with a wavelength of 1,064 nm that selectively targets the deep blood vessels of the dermis, heating it to stimulate new collagen formation. The…', intro_html_en = '<p>This is a neodymium laser with a wavelength of 1,064 nm that selectively targets the deep blood vessels of the dermis, heating it to stimulate new collagen formation. The key feature of this device is its 0.3 ms laser pulse duration (shorter than most neodymium vascular lasers), which makes it exceptionally safe and comfortable for the patient. </p>', body_html_en = '<p><strong>INDICATIONS:</strong></p>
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
<ul><li>Mild erythema (redness)</li><li>Mild edema (swelling)</li><li>Burning or itching in the area </li><li>Scabbing </li><li>Hyperpigmentation due to improper aftercare</li></ul>', seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'armonizacion-facial-2';
UPDATE treatments SET title_en = 'Intense Pulsed Light (IPL) Treatments', card_title_en = NULL, excerpt_en = 'Message us on WhatsApp and we''ll tell you all about this treatment.', intro_html_en = NULL, body_html_en = NULL, seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'luz-pulsada-intensa-ipl';
UPDATE treatments SET title_en = 'Tattoo Removal', card_title_en = NULL, excerpt_en = 'Message us on WhatsApp and we''ll tell you all about this treatment.', intro_html_en = NULL, body_html_en = NULL, seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'retiro-de-tatuajes';
UPDATE treatments SET title_en = 'IV Therapy', card_title_en = NULL, excerpt_en = 'Message us on WhatsApp and we''ll tell you all about this treatment.', intro_html_en = NULL, body_html_en = NULL, seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'sueroterapia';
UPDATE treatments SET title_en = 'Metabolic Treatment', card_title_en = NULL, excerpt_en = 'Message us on WhatsApp and we''ll tell you all about this treatment.', intro_html_en = NULL, body_html_en = NULL, seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'tratamiento-metabolico';
UPDATE treatments SET title_en = 'Neural Therapy', card_title_en = NULL, excerpt_en = 'Message us on WhatsApp and we''ll tell you all about this treatment.', intro_html_en = NULL, body_html_en = NULL, seo_title_en = NULL, meta_description_en = NULL WHERE slug = 'terapia-neural';
UPDATE pages SET title_en = 'Personal Data Protection Policy', content_html_en = '<p><em>Reference text. Please have it reviewed by your legal advisor before publishing.</em></p>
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
<p>This policy is effective from its publication, and data will be kept for as long as necessary to fulfill the purposes described and our legal obligations.</p>', meta_description_en = 'Personal data protection policy of Aesthetic Medicine Rionegro – Dr. Natalia Elejalde.' WHERE slug = 'politica-de-privacidad';
UPDATE pages SET title_en = 'Terms and Conditions of Sale', content_html_en = '<p><em>Reference text. Please have it reviewed by your legal advisor before publishing.</em></p>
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
<p>For any questions write to dranataliaelejalde@outlook.com or WhatsApp +57 314 696 2940.</p>', meta_description_en = 'Terms and conditions of the Aesthetic Medicine Rionegro online shop: payments, shipping, withdrawal and warranties.' WHERE slug = 'terminos-y-condiciones';
UPDATE team_members SET role_en = 'Physician', bio_en = 'Founder and medical director.' WHERE name = 'Natalia Elejalde';
UPDATE team_members SET role_en = 'Nursing Assistant', bio_en = NULL WHERE name = 'Carolina Arbeláez';
UPDATE testimonials SET role_en = 'Patient', content_en = 'I thought I would have to live with this scar for the rest of my life, but I discovered that I can always have a better version of my skin and my body in the right hands.' WHERE name = 'Mary G.';
UPDATE product_categories SET name_en = 'Treatment packages', description_en = 'Buy your sessions online and get 10% off your first purchase. A medical assessment is included.' WHERE slug = 'paquetes';
UPDATE product_categories SET name_en = 'Facial care', description_en = 'Dermocosmetics recommended by Dr. Natalia Elejalde for your daily skin care routine.' WHERE slug = 'cuidado-facial';
UPDATE product_categories SET name_en = 'Body care', description_en = 'Products to complement your body treatments at home.' WHERE slug = 'cuidado-corporal';
UPDATE product_categories SET name_en = 'Hair care', description_en = 'Strengthen your hair and prevent hair loss with specialized products.' WHERE slug = 'cuidado-capilar';
UPDATE products SET name_en = 'Clean Skin Pro Package · 3 sessions', short_description_en = 'Deep facial cleansing with advanced technology. Three sessions for clean, even and radiant skin.', description_html_en = '<p>A deep facial cleansing protocol using state-of-the-art technology that removes impurities, controls oiliness and improves skin texture.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>' WHERE sku = 'DEMO-PKG-001';
UPDATE products SET name_en = 'Skin Luminous Package · 3 sessions', short_description_en = 'A radiance and deep-hydration protocol for glowing skin.', description_html_en = '<p>A treatment designed to restore your skin’s natural glow, hydration and evenness.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>' WHERE sku = 'DEMO-PKG-002';
UPDATE products SET name_en = 'Underarm Laser Hair Removal Package · 6 sessions', short_description_en = 'High-power diode laser hair removal: long-lasting results and quick sessions.', description_html_en = '<p>Six sessions of high-power diode laser hair removal for the underarms. Technology certified in Europe and by the FDA.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>' WHERE sku = 'DEMO-PKG-003';
UPDATE products SET name_en = 'Preventive Hair Treatment Package · 4 sessions', short_description_en = 'Strengthens the hair fiber and prevents hair loss.', description_html_en = '<p>A four-session protocol to strengthen the scalp, stimulate growth and prevent hair loss.</p><p><strong>Includes a medical assessment.</strong> Before starting, Dr. Natalia Elejalde will evaluate your case to confirm the treatment is right for you. Book your sessions on WhatsApp after your purchase.</p>' WHERE sku = 'DEMO-PKG-004';
UPDATE products SET name_en = 'Hyaluronic Acid Hydrating Serum 30 ml', short_description_en = 'Intense hydration for all skin types. For daily use, morning and night.', description_html_en = '<p>A lightweight, fast-absorbing serum with multi-weight hyaluronic acid. Apply 3 to 4 drops to clean skin before your moisturizer.</p>' WHERE sku = 'DEMO-FAC-001';
UPDATE products SET name_en = 'Tinted Facial Sunscreen SPF 50+', short_description_en = 'Broad-spectrum protection with a natural finish. Ideal for skin with dark spots.', description_html_en = '<p>Daily sunscreen with UVA/UVB filters and a universal tint. Reapply every 3 hours.</p>' WHERE sku = 'DEMO-FAC-002';
UPDATE products SET name_en = 'Firming Body Cream 200 ml', short_description_en = 'The perfect complement to your skin-laxity and body-contouring treatments.', description_html_en = '<p>A lightweight cream that helps improve skin firmness and elasticity. Apply with upward massage twice a day.</p>' WHERE sku = 'DEMO-COR-001';
UPDATE products SET name_en = 'Anti-Hair-Loss Strengthening Shampoo 250 ml', short_description_en = 'Gentle cleansing that strengthens hair from the root.', description_html_en = '<p>A shampoo with active ingredients that strengthen the hair fiber and help reduce hair loss. A complement to our hair treatments.</p>' WHERE sku = 'DEMO-CAP-001';
