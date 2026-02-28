
function quadcitov2pdf111(nombreCompleto,fechareporte,genero,ptaz, ptve, ptro, ptam, ptcaz, ptcve, ptcro, ptcam, codce)
{
                // PAG 1  - PORTADA
                const { jsPDF } = window.jspdf;
                let doc = new jsPDF('p','in','a4'); //dpi 72
                doc.setPage(1);
                const cnvpor = document.getElementById('portadarep');
                doc.addImage(cnvpor, 'PNG', 0.0,0.0,8.2, 11.8);
                doc.setFontSize(14);
                doc.setTextColor(0,0,0);
                doc.text(nombreCompleto,4.5,7.6);
                doc.text(fechareporte,4.5 ,7.9);

                //-------------- PAG 2 -------------
                //----------------------------------
                doc.addPage();
                doc.setPage(2);
                doc.setFillColor(255, 255, 255);
                doc.setTextColor("#f98e00");
                doc.rect(0, 0, 8.5, 12, "F");
                //-----Fila 1
                doc.setFontSize(16);
                doc.setFont('Helvetica');
                doc.text('¿POR QUE ES IMPORTANTE', 0.3, 1.3);
                doc.text(' CONOCER TU CEREBRO?', 0.3, 1.6);

                const pag2text1 = document.getElementById('pag2text1');
                doc.setTextColor(0,0,0);
                pag2text1lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag2text1.innerText, 4.2);
                let verticalOffset = 2;
                doc.text(0.4, verticalOffset + 12 / 72, pag2text1lines,{maxWidth: 4.2, align: "justify"})

                const cnvpag2_img1 = document.getElementById('cnvpag2_img1');
                doc.addImage(cnvpag2_img1, 'PNG', 5.1, 1.1, 2.4, 2.6);
                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 4.3, 7.95, 4.3);

                //-----Fila 2
                const cnvpag2_img2 = document.getElementById('cnvpag2_img2');
                doc.addImage(cnvpag2_img2, 'PNG', 0.5, 4.8, 3.3, 2.4);
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.text('TE PRESENTAMOS', 5.8, 5.1);
                doc.text('QUAD®', 5.8, 5.4);

                const pag2text2 = document.getElementById('pag2text2');
                verticalOffset = 5.7;
                doc.setTextColor(0,0,0);
                pag2text2lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag2text2.innerText, 3.5);
                doc.text(4.5, verticalOffset + 12 / 72, pag2text2lines,{maxWidth: 3.5, align: "justify"})

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 7.8, 7.95, 7.8);

                //------------------Fila 3----------------------------
                const pag2text4 = document.getElementById('pag2text4');
                doc.setTextColor(0,0,0);
                pag2text4line = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag2text4.innerText, 4.2);
                verticalOffset = 8.8;
                doc.text(0.3, verticalOffset + 12 / 72, pag2text4line,{maxWidth: 4.2, align: "justify"})

                const cnvpag2_img3 = document.getElementById('cnvpag2_img3');
                doc.addImage(cnvpag2_img3, 'PNG', 5.2, 8.3, 2.7, 2.1);

                //------------- PAG 3 --------------
                doc.addPage();
                doc.setPage(3);
                doc.setFillColor(255, 255, 255);
                doc.rect(0, 0, 8.5, 12, "F");
                const pag3text1 = document.getElementById('pag3text1');

                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Helvetica');
                doc.text('COMENCEMOS', 0.3, 0.8);
                doc.text(pag3text1.innerText, 0.3, 1.1);



                if (genero == 'M')
                {
                    const cnvpag3_generoM = document.getElementById('cnvpag3_generoM');
                    doc.addImage(cnvpag3_generoM, 'PNG', 0.8, 1.4, 2.2, 2.2);
                }
                else
                {
                    const cnvpag3_generoF = document.getElementById('cnvpag3_generoF');
                    doc.addImage(cnvpag3_generoF, 'PNG', 0.8, 1.9, 2.2, 2.2);
                }

                const pag3text2 = document.getElementById('pag3text2');
                verticalOffset = 0.4;
                doc.setTextColor("#000");
                pag3text2lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag3text2.innerText, 3.5);
                //doc.text(4.0, verticalOffset + 12 / 72, pag3text2lines)
                doc.text(4.0, verticalOffset + 12 / 72, pag3text2lines,{maxWidth: 3.8, align: "justify"})



                //doc.text(4.0, verticalOffset + 12 / 72, pag3text2lines,{maxWidth: 4.0, align: "justify"})

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.01);
                doc.line(3.9, 4.0, 3.9, 7.4);
                doc.setLineWidth(0.025);
                doc.line(0.3, 3.8, 7.95, 3.8);
                doc.line(0.3, 7.5, 7.95, 7.5);

                doc.setTextColor("#f98e00");
                doc.text('USO DE HEMISFERIOS CEREBRALES', 0.3, 4.1);
                doc.text('DESCRIPTORES DE TUS HEMISFERIOS', 4.6, 4.1);
                doc.text('CAPAS CEREBRALES', 0.3, 7.8);
                doc.text('USO DE CAPAS CEREBRALES', 6.0, 7.8);

                doc.text('(TEORÍA SPERRY, 1961)', 0.3, 4.3);
                doc.text('(TEORÍA MACLEAN, 1952)', 6.3, 8.0);

                const pag3text3 = document.getElementById('pag3text3');
                console.log(pag3text3);
                verticalOffset = 4.5;
                doc.setTextColor("#000");
                pag3text3lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag3text3.innerText, 3.3);
                doc.text(0.3, verticalOffset + 12 / 72, pag3text3lines)



                const pag3text4 = document.getElementById('pag3text4');
                verticalOffset = 8.2;
                doc.setTextColor("#000");
                pag3text4lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag3text4.innerText, 3.5)
                doc.text(4.2, verticalOffset + 12 / 72, pag3text4lines)


                const cnvpag3_hemisferios = document.getElementById('cnvDescriptores');
                doc.addImage(cnvpag3_hemisferios, 'PNG', 4.8, 4.2, 2.4, 2.8);

                const cnvpag3_leyhemisferios = document.getElementById('leyandahemisferios');
                doc.addImage(cnvpag3_leyhemisferios, 'PNG', 4.2, 7.1, 3.3, 0.3);

                doc.setFontSize(7);

                doc.setTextColor("#000");
                doc.setFont('Helvetica');
                doc.text('Numérico', 4.1, 4.4);
                doc.text('Racional', 4.1, 4.8);
                doc.text('Resolutor', 4.1, 5.1);
                doc.text('Deductivo', 4.1, 5.5);
                doc.text('Directivo', 4.1, 5.8);
                doc.text('Procedimental', 4.1, 6.1);
                doc.text('Articulado', 4.1, 6.5);
                doc.text('Estructurado', 4.1, 6.8);

                doc.text('Conceptual', 7.6, 4.4);
                doc.text('Creativo', 7.7, 4.8);
                doc.text('Metafórico', 7.6, 5.1);
                doc.text('Imaginativo', 7.6, 5.5);
                doc.text('Comunicador', 7.5, 5.8);
                doc.text('Apasionado', 7.6, 6.1);
                doc.text('Empático', 7.7, 6.5);
                doc.text('Capacitador', 7.6, 6.8);

                const cnvpag3_capas = document.getElementById('cnvCapaCerebral');
                doc.addImage(cnvpag3_capas, 'PNG', 0.3, 8.0, 3.5, 3.0);

                const cnvpag3_leycapas = document.getElementById('leyandacapascerebrales');
                doc.addImage(cnvpag3_leycapas, 'PNG', 0.8, 10.7, 3.3, 0.3);

                doc.text('Cazador', 0.8, 8.0);
                doc.text('Generador de Ideas', 2.2, 8.0);

                doc.text('Recolector', 1.4, 10.5);
                doc.text('Influyente', 3.1, 10.5);

                // //------------- PAG 4 ---------
                doc.addPage();
                doc.setPage(4);
                const cnvpag4_img1 = document.getElementById('cnvpag4_img1');
                doc.addImage(cnvpag4_img1, 'PNG', 0.4, 1.0 ,3.2, 2.0);

                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.text('BRAIN QUAD THEORY', 5.0, 1.0);

                const pag4text1 = document.getElementById('pag4text1');
                verticalOffset = 1.3;
                doc.setTextColor(0,0,0);
                pag4text1lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag4text1.innerText, 3.5);
                doc.text(4.0, verticalOffset + 12 / 72, pag4text1lines,{maxWidth: 4.0, align: "justify"})

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 3.5, 7.95, 3.5);

                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Helvetica');
                doc.text('AHORA ANALIZAREMOS TU PUNTAJE', 0.3, 3.9);
                doc.text('NÚCLEO …', 0.3, 4.2);
                doc.setFontSize(12);
                doc.setTextColor("#f98e00");
                doc.text('TUS PUNTAJES', 3.5, 4.5);

                const cnvcomportamienton = document.getElementById('comportamienton');
                const imgcomportamienton = cnvcomportamienton.toDataURL('image/png',1.0);
                doc.addImage(imgcomportamienton, 'PNG', 2.3, 4.7, 3.7, 3.7);

                const pag4text2 = document.getElementById('pag4text2');
                verticalOffset = 9.0;
                doc.setTextColor(0,0,0);
                pag4text2lines = doc.setFont('Helvetica')
                .setFontSize(10)
                .splitTextToSize(pag4text2.innerText, 3.5);
                doc.text(0.3, verticalOffset + 12 / 72, pag4text2lines,{maxWidth: 4.0, align: "justify"})

                doc.setFontSize(10);
                doc.setTextColor("#0d8cee");
                doc.text(4.9, 10.5, ptaz );
                doc.text(5.8, 10.5, ptve );
                doc.text(6.6, 10.5, ptro );
                doc.text(7.4, 10.5, ptam );

                const pag4imgnz = document.getElementById('pag4imgnz');
                doc.addImage(pag4imgnz, 'PNG', 4.8, 9.6, 0.7, 0.7);
                const pag4imgnv = document.getElementById('pag4imgnv');
                doc.addImage(pag4imgnv, 'PNG', 5.6, 9.6, 0.7, 0.7);
                const pag4imgnr = document.getElementById('pag4imgnr');
                doc.addImage(pag4imgnr, 'PNG', 6.4, 9.6, 0.7, 0.7);
                const pag4imgna = document.getElementById('pag4imgna');
                doc.addImage(pag4imgna, 'PNG', 7.2, 9.6, 0.7, 0.7);

                //------------- PAG 5 ---------------
                doc.addPage();
                doc.setPage(5);
                doc.setTextColor("#f98e00");
                doc.setFontSize(28);
                //doc.text(0.3, verticalOffset + 12 / 72, 'DESCRIPTOR DE CUADRANTES',{maxWidth: 6.0, align: "center"})
                doc.text('DESCRIPTOR DE CUADRANTES', 4.1, 0.9,{align: 'center'});
                doc.setFontSize(32);
                doc.text('SEGÚN TU PUNTAJE', 4.2, 1.6,{align: 'center'});
                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 2.1, 7.95, 2.1);
                doc.addImage(pag4imgnz, 'PNG', 0.4, 2.7, 0.7, 0.7);
                doc.addImage(pag4imgna, 'PNG', 4.4, 2.7, 0.7, 0.7);

                doc.setLineWidth(0.01);
                doc.line(4.1, 2.2, 4.1, 8.4);

                const pag5textaz = document.getElementById('pag5textaz');
                const pag5textam = document.getElementById('pag5textam');
                doc.setFontSize(14);

                doc.text(pag5textaz.innerText, 1.3, 3.1);
                doc.text(pag5textam.innerText, 5.3, 3.1);

                const pag5textazdet = document.getElementById('pag5textazdet');
                verticalOffset = 3.9;
                doc.setTextColor(0,0,0);

                // const pag5textazdetlines = doc.setFont('Helvetica')
                // doc.setFontSize(10)
                // doc.splitTextToSize(pag5textazdet.innerText, 3.0);
                // doc.text(0.3, verticalOffset + 12 / 72, pag5textazdetlines)

                pag5textazdetlines = doc.setFont('Helvetica')
                setFontSize(10)
                splitTextToSize(pag5textazdet.innerText, 3.0);
                doc.text(0.3, verticalOffset + 12 / 72, pag5textazdetlines)


                // const pag5textamdet = document.getElementById('pag5textamdet');
                // verticalOffset = 3.9;
                // doc.setTextColor(0,0,0);
                // pag5textamdetlines = doc.setFont('Helvetica')
                // .setFontSize(10)
                // .splitTextToSize(pag5textamdet.innerText, 3.3);
                // doc.text(4.4, verticalOffset + 12 / 72, pag5textamdetlines,{maxWidth: 3.4, align: "justify"})

                //------------- PAG 6 ------------------
                // doc.addPage();
                // doc.setPage(6);
                // doc.setTextColor("#f98e00");
                // doc.setFontSize(28);

                // doc.text('DESCRIPTOR DE CUADRANTES', 4.1, 0.9,{align: 'center'});
                // doc.setFontSize(32);
                // doc.text('SEGÚN TU PUNTAJE', 4.2, 1.6,{align: 'center'});
                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.025);
                // doc.line(0.3, 2.1, 7.95, 2.1);
                // doc.addImage(pag4imgnr, 'PNG', 0.4, 2.7, 0.7, 0.7);
                // doc.addImage(pag4imgnv, 'PNG', 4.4, 2.7, 0.7, 0.7);

                // doc.setLineWidth(0.01);
                // doc.line(4.1, 2.2, 4.1, 8.4);
                // const pag6textve = document.getElementById('pag5textve');
                // const pag6textro = document.getElementById('pag5textro');
                // doc.setFontSize(14);

                // doc.text(pag6textve.innerText, 1.3, 3.1);
                // doc.text(pag6textro.innerText, 5.3, 3.1);

                // const pag6textrodet = document.getElementById('pag6textrodet');
                // verticalOffset = 3.9;
                // doc.setTextColor(0,0,0);
                // pag6textrodetlines = doc.setFont('Helvetica')
                // .setFontSize(10)
                // .splitTextToSize(pag6textrodet.innerText, 3.4);
                // doc.text(0.4, verticalOffset + 12 / 72, pag6textrodetlines,{maxWidth: 3.4, align: "justify"})

                // const pag6textvedet = document.getElementById('pag6textvedet');
                // verticalOffset = 3.9;
                // doc.setTextColor(0,0,0);
                // pag6textvedetlines = doc.setFont('Helvetica')
                // .setFontSize(10)
                // .splitTextToSize(pag6textvedet.innerText, 3.4);
                // doc.text(4.4, verticalOffset + 12 / 72, pag6textvedetlines,{maxWidth: 3.4, align: "justify"})

                // // ------------------PAG 7 --------------------
                // doc.addPage();
                // doc.setPage(7);
                // //-----Fila 1
                // doc.setFontSize(16);
                // doc.setTextColor("#f98e00");
                // doc.setFont('Helvetica');
                // doc.text('LA OTRA CARA', 0.3, 0.9);
                // doc.text('DE TU CEREBRO', 0.3, 1.2);

                // const pag7text1 = document.getElementById('pag7text1');
                // doc.setTextColor(0,0,0);
                // pag7text1lines = doc.setFont('Helvetica')
                // .setFontSize(10)
                // .splitTextToSize(pag7text1.innerText, 4.2);
                // verticalOffset = 1.5;
                // doc.text(0.3, verticalOffset + 12 / 72, pag7text1lines,{maxWidth: 4.2, align: "justify"})

                // const cnvpag7_img1 = document.getElementById('cnvpag7_img1');
                // doc.addImage(cnvpag7_img1, 'PNG', 5.3, 0.7, 2.4, 2.4);

                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.025);
                // doc.line(0.3, 3.1, 7.95, 3.1);

                // // ---fila 2
                // doc.setFontSize(16);
                // doc.setTextColor("#f98e00");
                // doc.setFont("Helvetica","bold");
                // doc.text('AHORA ANALIZAREMOS TU PUNTAJE', 0.3, 3.5);
                // doc.text('CIRCUNSTANCIAL ...', 0.3, 3.8);
                // doc.setFontSize(12);
                // doc.setTextColor("#0d8cee");
                // doc.text('COMPARATIVA PUNTAJE POR CUADRANTE', 2.4, 4.2);

                // const cnvcomportamientoc = document.getElementById('comportamientoc');
                // const imgcomportamientoc = cnvcomportamientoc.toDataURL('image/png',1.0);
                // doc.addImage(imgcomportamientoc, 'PNG', 2.3, 4.8, 3.7, 3.7);

                // const cnvpag7_leycomporc = document.getElementById('leyendacomportamientoc');
                // doc.addImage(cnvpag7_leycomporc, 'PNG', 2.6, 8.5, 3.3, 0.3);

                // const cnvpag7_leycompor = document.getElementById('leyendacomparativa');
                // doc.addImage(cnvpag7_leycompor, 'PNG', 2.6, 8.7, 3.3, 0.3);

                // const pag7text2 = document.getElementById('pag7text2');
                // doc.setTextColor(0,0,0);
                // pag7text2lines = doc.setFont('Helvetica')
                // .setFontSize(10)
                // .splitTextToSize(pag7text2.innerText, 3.5);
                // verticalOffset = 9.5;
                // doc.text(0.3, verticalOffset + 12 / 72, pag7text2lines,{maxWidth: 3.5, align: "justify"})

                // doc.setFontSize(10);
                // doc.setTextColor("#0d8cee");
                // doc.text(4.6, 10.5, ptcaz );
                // doc.text(5.5, 10.5, ptcve );
                // doc.text(6.3, 10.5, ptcro );
                // doc.text(7.1, 10.5, ptcam );

                // doc.addImage(pag4imgnz, 'PNG', 4.5, 9.6, 0.7, 0.7);
                // doc.addImage(pag4imgnv, 'PNG', 5.3, 9.6, 0.7, 0.7);
                // doc.addImage(pag4imgnr, 'PNG', 6.1, 9.6, 0.7, 0.7);
                // doc.addImage(pag4imgna, 'PNG', 6.9, 9.6, 0.7, 0.7);

                // // ------------------PAG 8 --------------------
                // doc.addPage();
                // doc.setPage(8);

                // doc.setFontSize(18);
                // doc.setTextColor("#0d8cee");
                // doc.setFont('Helvetica','bold');
                // doc.text('RECOMENDACIONES SEGÚN TU PERFIL CEREBRAL', 0.9, 0.4);

                // doc.setFontSize(16);
                // doc.setTextColor("#f98e00");
                // doc.setFont('Helvetica','normal');
                // doc.text('ORIENTACIÓN VOCACIONAL', 0.3, 0.8);
                // doc.setFont('Helvetica','bold');
                // doc.text('CEREBRAL', 0.3, 1.1);

                // const cnvpag8_img1 = document.getElementById('cnvpag8_img1');
                // doc.addImage(cnvpag8_img1, 'PNG', 7.0, 0.5, 0.9, 0.8);


                // // ------------------NÚCLEO vs PROFESIONES ------------------------
                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.015);
                // doc.line(0.3, 1.4, 7.95, 1.4);

                // doc.setFontSize(12);
                // doc.setTextColor("#0d8cee");
                // doc.setFont("Helvetica","bold");
                // doc.text('NÚCLEO vs PROFESIONES', 3.0, 1.6);

                // doc.setTextColor("#000");
                // const pag8profesion1 = document.getElementById('pag8profesion1');
                // pag8profesion1lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8profesion1.innerText, 1.9);
                // verticalOffset = 1.7;
                // doc.text(0.3, verticalOffset + 12 / 72, pag8profesion1lines,{maxWidth: 1.9, align: "left"})

                // const pag8profesion2 = document.getElementById('pag8profesion2');
                // pag8profesion2lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8profesion2.innerText, 1.9);
                // verticalOffset = 1.7;
                // doc.text(2.2, verticalOffset + 12 / 72, pag8profesion2lines,{maxWidth: 1.9, align: "left"})

                // const pag8profesion3 = document.getElementById('pag8profesion3');
                // pag8profesion3lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8profesion3.innerText, 1.9);
                // verticalOffset = 1.7;
                // doc.text(4.2, verticalOffset + 12 / 72, pag8profesion3lines,{maxWidth: 1.9, align: "left"})

                // const pag8profesion4 = document.getElementById('pag8profesion4');
                // pag8profesion4lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8profesion4.innerText, 1.9);
                // verticalOffset = 1.7;
                // doc.text(6.2, verticalOffset + 12 / 72, pag8profesion4lines,{maxWidth: 1.9, align: "left"})

                // const cnvprofesion1 = document.getElementById('profesion1');
                // const imgprofesion1 = cnvprofesion1.toDataURL('image/png',1.0);
                // doc.addImage(imgprofesion1, 'PNG', 0.3, 2.2, 1.5, 1.5);

                // const cnvprofesion2 = document.getElementById('profesion2');
                // const imgprofesion2 = cnvprofesion2.toDataURL('image/png',1.0);
                // doc.addImage(imgprofesion2, 'PNG', 2.3, 2.2, 1.5, 1.5);

                // const cnvprofesion3 = document.getElementById('profesion3');
                // const imgprofesion3 = cnvprofesion3.toDataURL('image/png',1.0);
                // doc.addImage(imgprofesion3, 'PNG', 4.3, 2.2, 1.5, 1.5);

                // const cnvprofesion4 = document.getElementById('profesion4');
                // const imgprofesion4 = cnvprofesion4.toDataURL('image/png',1.0);
                // doc.addImage(imgprofesion4, 'PNG', 6.3, 2.2, 1.5, 1.5);

                // const cnvpag8_leyendacarreras = document.getElementById('leyendacarreras');
                // doc.addImage(cnvpag8_leyendacarreras, 'PNG', 2.6, 3.7, 3.3, 0.3);

                // //---------------- NÚCLEO vs TECNOLOGÍAS -----------------------------
                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.015);
                // doc.line(0.3, 4.1, 7.95, 4.1);

                // doc.setFontSize(12);
                // doc.setTextColor("#0d8cee");
                // doc.setFont("Helvetica","bold");
                // doc.text('NÚCLEO vs TECNOLOGÍAS', 3.0, 4.3);

                // doc.setTextColor("#000");
                // const pag8tecnologia1 = document.getElementById('pag8tecnologia1');
                // pag8tecnologia1lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8tecnologia1.innerText, 1.9);
                // verticalOffset = 4.4;
                // doc.text(0.3, verticalOffset + 12 / 72, pag8tecnologia1lines,{maxWidth: 1.9, align: "left"})

                // const pag8tecnologia2 = document.getElementById('pag8tecnologia2');
                // pag8tecnologia2lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8tecnologia2.innerText, 1.9);
                // verticalOffset = 4.4;
                // doc.text(2.3, verticalOffset + 12 / 72, pag8tecnologia2lines,{maxWidth: 1.9, align: "left"})

                // const pag8tecnologia3 = document.getElementById('pag8tecnologia3');
                // pag8tecnologia3lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8tecnologia3.innerText, 1.9);
                // verticalOffset = 4.4;
                // doc.text(4.3, verticalOffset + 12 / 72, pag8tecnologia3lines,{maxWidth: 1.9, align: "left"})

                // const pag8tecnologia4 = document.getElementById('pag8tecnologia4');
                // pag8tecnologia4lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8tecnologia4.innerText, 1.9);
                // verticalOffset = 4.4;
                // doc.text(6.3, verticalOffset + 12 / 72, pag8tecnologia4lines,{maxWidth: 1.9, align: "left"})

                // const cnvtecnologia1 = document.getElementById('tecnologia1');
                // const imgtecnologia1 = cnvtecnologia1.toDataURL('image/png',1.0);
                // doc.addImage(imgtecnologia1, 'PNG', 0.3, 4.8, 1.5, 1.5);

                // const cnvtecnologia2 = document.getElementById('tecnologia2');
                // const imgtecnologia2 = cnvtecnologia2.toDataURL('image/png',1.0);
                // doc.addImage(imgtecnologia2, 'PNG', 2.3, 4.8, 1.5, 1.5);

                // const cnvtecnologia3 = document.getElementById('tecnologia3');
                // const imgtecnologia3 = cnvtecnologia3.toDataURL('image/png',1.0);
                // doc.addImage(imgtecnologia3, 'PNG', 4.3, 4.8, 1.5, 1.5);

                // const cnvtecnologia4 = document.getElementById('tecnologia4');
                // const imgtecnologia4 = cnvtecnologia4.toDataURL('image/png',1.0);
                // doc.addImage(imgtecnologia4, 'PNG', 6.3, 4.8, 1.5, 1.5);

                // const cnvpag8_leyendacarreras2 = document.getElementById('leyendacarreras2');
                // doc.addImage(cnvpag8_leyendacarreras2, 'PNG', 2.6, 6.3, 3.3, 0.3);

                // //---------------- NÚCLEO vs CARRERAS NUEVAS -----------------------------
                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.015);
                // doc.line(0.3, 6.7, 7.95, 6.7);

                // doc.setFontSize(12);
                // doc.setTextColor("#0d8cee");
                // doc.setFont("Helvetica","bold");
                // doc.text('NÚCLEO vs CARRERAS NUEVAS', 2.8, 6.9);

                // doc.setTextColor("#000");
                // const pag8nueva1 = document.getElementById('pag8nueva1');
                // pag8nueva1lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8nueva1.innerText, 1.9);
                // verticalOffset = 7.0;
                // doc.text(0.3, verticalOffset + 12 / 72, pag8nueva1lines,{maxWidth: 1.9, align: "left"})

                // const pag8nueva2 = document.getElementById('pag8nueva2');
                // pag8nueva2lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8nueva2.innerText, 1.9);
                // verticalOffset = 7.0;
                // doc.text(2.3, verticalOffset + 12 / 72, pag8nueva2lines,{maxWidth: 1.9, align: "left"})

                // const pag8nueva3 = document.getElementById('pag8nueva3');
                // pag8nueva3lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8nueva3.innerText, 1.9);
                // verticalOffset = 7.0;
                // doc.text(4.3, verticalOffset + 12 / 72, pag8nueva3lines,{maxWidth: 1.9, align: "left"})

                // const pag8nueva4 = document.getElementById('pag8nueva4');
                // pag8nueva4lines = doc.setFont('Helvetica')
                // .setFontSize(8)
                // .splitTextToSize(pag8nueva4.innerText, 1.9);
                // verticalOffset = 7.0;
                // doc.text(6.3, verticalOffset + 12 / 72, pag8nueva4lines,{maxWidth: 1.9, align: "left"})

                // const cnvnueva1 = document.getElementById('nueva1');
                // const imgnueva1 = cnvnueva1.toDataURL('image/png',1.0);
                // doc.addImage(imgnueva1, 'PNG', 0.3, 7.4, 1.5, 1.5);

                // const cnvnueva2 = document.getElementById('nueva2');
                // const imgnueva2 = cnvnueva2.toDataURL('image/png',1.0);
                // doc.addImage(imgnueva2, 'PNG', 2.3, 7.4, 1.5, 1.5);

                // const cnvnueva3 = document.getElementById('nueva3');
                // const imgnueva3 = cnvnueva3.toDataURL('image/png',1.0);
                // doc.addImage(imgnueva3, 'PNG', 4.3, 7.4, 1.5, 1.5);

                // const cnvnueva4 = document.getElementById('nueva4');
                // const imgnueva4 = cnvnueva4.toDataURL('image/png',1.0);
                // doc.addImage(imgnueva4, 'PNG', 6.3, 7.4, 1.5, 1.5);

                // const cnvpag8_leyendacarreras3 = document.getElementById('leyendacarreras3');
                // doc.addImage(cnvpag8_leyendacarreras2, 'PNG', 2.6, 8.9, 3.3, 0.3);

                // //---------------- NÚCLEO vs TUS CARRERAS SELECCIONADAS -----------------------------
                // doc.setDrawColor(13, 140, 238);
                // doc.setLineWidth(0.015);
                // doc.line(0.3, 9.3, 7.95, 9.3);

                // doc.setFontSize(12);
                // doc.setTextColor("#0d8cee");
                // doc.setFont("Helvetica","bold");
                // doc.text('NÚCLEO vs TUS CARRERAS SELECCIONADAS', 2.4, 9.5);

                // doc.setTextColor("#000");
                // const pag8seleccionada1 = document.getElementById('pag8seleccionada1');
                // if (pag8seleccionada1 !== null)
                // {
                //     pag8seleccionada1lines = doc.setFont('Helvetica')
                //     .setFontSize(8)
                //     .splitTextToSize(pag8seleccionada1.innerText, 1.9);
                //     verticalOffset = 9.6;
                //     doc.text(0.3, verticalOffset + 12 / 72, pag8seleccionada1lines,{maxWidth: 1.9, align: "left"})

                //     const cnvseleccionada1 = document.getElementById('seleccionada1');
                //     const imgseleccionada1 = cnvseleccionada1.toDataURL('image/png',1.0);
                //     doc.addImage(imgseleccionada1, 'PNG', 0.3, 10.0, 1.5, 1.5);
                // }

                // const pag8seleccionada2 = document.getElementById('pag8seleccionada2');
                // if (pag8seleccionada2 !== null)
                // {
                //     pag8seleccionada2lines = doc.setFont('Helvetica')
                //     .setFontSize(8)
                //     .splitTextToSize(pag8seleccionada2.innerText, 1.9);
                //     verticalOffset = 9.6;
                //     doc.text(2.3, verticalOffset + 12 / 72, pag8seleccionada2lines,{maxWidth: 1.9, align: "left"})

                //     const cnvseleccionada2 = document.getElementById('seleccionada2');
                //     const imgseleccionada2 = cnvseleccionada2.toDataURL('image/png',1.0);
                //     doc.addImage(imgseleccionada2, 'PNG', 2.3, 10.0, 1.5, 1.5);
                // }

                // const pag8seleccionada3 = document.getElementById('pag8seleccionada3');
                // if (pag8seleccionada3 !== null)
                // {
                //     pag8seleccionada3lines = doc.setFont('Helvetica')
                //     .setFontSize(8)
                //     .splitTextToSize(pag8seleccionada3.innerText, 1.9);
                //     verticalOffset = 9.6;
                //     doc.text(4.3, verticalOffset + 12 / 72, pag8seleccionada3lines,{maxWidth: 1.9, align: "left"})

                //     const cnvseleccionada3 = document.getElementById('seleccionada3');
                //     const imgseleccionada3 = cnvseleccionada3.toDataURL('image/png',1.0);
                //     doc.addImage(imgseleccionada3, 'PNG', 4.3, 10.0, 1.5, 1.5);

                // }

                // const pag8seleccionada4 = document.getElementById('pag8seleccionada4');
                // if (pag8seleccionada4 !== null)
                // {
                //     pag8seleccionada4lines = doc.setFont('Helvetica')
                //     .setFontSize(8)
                //     .splitTextToSize(pag8seleccionada4.innerText, 1.9);
                //     verticalOffset = 9.6;
                //     doc.text(6.3, verticalOffset + 12 / 72, pag8seleccionada4lines,{maxWidth: 1.9, align: "left"})

                //     const cnvseleccionada4 = document.getElementById('seleccionada4');
                //     const imgseleccionada4 = cnvseleccionada4.toDataURL('image/png',1.0);
                //     doc.addImage(imgseleccionada4, 'PNG', 6.3, 10.0, 1.5, 1.5);
                // }

                // // -------------PAG 9- CONTRAPORTADA----------------
                // doc.addPage();
                // doc.setPage(9);
                // const cnvcontra = document.getElementById('contraportadarep');
                // doc.addImage(cnvcontra, 'PNG', 0.0,0.0,8.2, 11.8);

                //------------Nombre Archivo---------------
                var nombreArchivo = 'Quadcito ' + nombreCompleto;
                doc.save(nombreArchivo);
            }
