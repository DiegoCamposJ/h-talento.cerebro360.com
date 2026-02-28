//function downloadPDF(nombreCompleto,fechareporte,genero)
function downloadPDF(nombreCompleto,fechareporte,genero,ptaz, ptve, ptro, ptam, ptcaz, ptcve, ptcro, ptcam, codce)
{

                // PAG 1  - PORTADA
                let doc = new jsPDF('p','in','a4'); //dpi 72
                //margin = 1;  // 1 inch

                doc.setPage(1);
                var imgP = new Image();
                const cnvpor = document.getElementById('portadarep');
                imgP.src = cnvpor.src;


                doc.addImage(cnvpor, 'PNG', 0.0 ,0.3, 8.3, 11.5);
                doc.setFontSize(14);
                doc.setTextColor(255,255,255);
                doc.text('Desarrollado para: ',2.2,7.5);
                doc.text('Fecha Emisión: ',2.2,8.1);
                doc.text(fechareporte,4.2 ,8.1);
                doc.setFontType("bold");
                doc.text(nombreCompleto,2.2,7.8);

                //-------------- PAG 2 -------------
                //----------------------------------
                doc.addPage();
                doc.setPage(2);
                //-----Fila 1
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("normal");
                doc.text('¿POR QUE ES IMPORTANTE', 0.3, 1.3);
                doc.setFontType("bold");
                doc.text(' CONOCER TU CEREBRO?', 0.3, 1.6);

                const pag2text1 = document.getElementById('pag2text1');
                doc.setTextColor(0,0,0);
                pag2text1lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag2text1.innerText, 4.2);
                let verticalOffset = 2;
                doc.text(0.3, verticalOffset + 12 / 72, pag2text1lines)

                const cnvpag2_img1 = document.getElementById('cnvpag2_img1');
                doc.addImage(cnvpag2_img1, 'PNG', 5.3, 1.1, 2.4, 2.6);
                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 4.3, 7.95, 4.3);


                //-----Fila 2
                const cnvpag2_img2 = document.getElementById('cnvpag2_img2');
                doc.addImage(cnvpag2_img2, 'PNG', 0.5, 4.8, 3.3,2.5);
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFontType("normal");
                doc.text('TE PRESENTAMOS', 5.8, 5.1);
                doc.setFontType("bold");
                doc.text(' A QUAD®', 6.8, 5.4);

                const pag2text2 = document.getElementById('pag2text2');
                verticalOffset = 5.7;
                doc.setTextColor(0,0,0);
                pag2text2lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag2text2.innerText, 3.5);
                doc.text(4.5, verticalOffset + 12 / 72, pag2text2lines)

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 7.8, 7.95, 7.8);


                //----Fila 3
                const pag2text4 = document.getElementById('pag2text4');
                doc.setTextColor(0,0,0);
                pag2text4line = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag2text4.innerText, 4.2);
                verticalOffset = 8.8;
                doc.text(0.3, verticalOffset + 12 / 72, pag2text4line);
                const cnvpag2_img3 = document.getElementById('cnvpag2_img3');
                doc.addImage(cnvpag2_img3, 'PNG', 4.9, 8.3, 2.9, 2.1);

                //------------- PAG 3 --------------
                //----------------------------------
                doc.addPage();
                doc.setPage(3);
                const pag3text1 = document.getElementById('pag3text1');

                //-----Fila 1
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("normal");
                doc.text('COMENCEMOS', 0.3, 0.8);
                doc.setFontType("bold");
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
                doc.setTextColor(0,0,0);
                pag3text2lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag3text2.innerText, 3.5);
                doc.text(4.5, verticalOffset + 12 / 72, pag3text2lines)

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.01);
                doc.line(3.9, 4.0, 3.9, 7.4);
                doc.setLineWidth(0.025);
                doc.line(0.3, 3.8, 7.95, 3.8);
                doc.line(0.3, 7.5, 7.95, 7.5);

                doc.setTextColor("#f98e00");
                doc.setFontType("bold");
                doc.text('USO DE HEMISFERIOS CEREBRALES', 0.3, 4.1);
                doc.text('DESCRIPTORES DE TUS HEMISFERIOS', 4.6, 4.1);
                doc.text('CAPAS CEREBRALES', 0.3, 7.7);
                doc.text('USO DE CAPAS CEREBRALES', 6.0, 7.7);

                doc.setFontType("normal");
                doc.text('(TEORÍA SPERRY, 1961)', 0.3, 4.3);
                doc.text('(TEORÍA MACLEAN, 1952)', 6.3, 7.9);

                const pag3text3 = document.getElementById('pag3text3');
                verticalOffset = 4.5;
                doc.setTextColor(0,0,0);
                pag3text3lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag3text3.innerText, 3.2);
                doc.text(0.3, verticalOffset + 12 / 72, pag3text3lines)

                const pag3text4 = document.getElementById('pag3text4');
                verticalOffset = 8.2;
                doc.setTextColor(0,0,0);
                pag3text4lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag3text4.innerText, 3.5);
                doc.text(4.5, verticalOffset + 12 / 72, pag3text4lines)

                const cnvpag3_hemisferios = document.getElementById('cnvDescriptores');
                doc.addImage(cnvpag3_hemisferios, 'PNG', 4.8, 4.2, 2.4, 2.8);

                const cnvpag3_leyhemisferios = document.getElementById('leyandahemisferios');
                doc.addImage(cnvpag3_leyhemisferios, 'PNG', 4.2, 7.1, 3.3, 0.3);

                doc.setFontSize(7);
                doc.setTextColor(0,0,0);
                doc.setFont('Arial');
                doc.setFontType("bold");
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

                doc.text('Cazador', 0.8, 7.9);
                doc.text('Generador de Ideas', 2.2, 7.9);

                doc.text('Recolector', 1.4, 10.5);
                doc.text('Influyente', 3.1, 10.5);



                // //------------- PAG 4 ---------
                doc.addPage();
                doc.setPage(4);
                const cnvpag4_img1 = document.getElementById('cnvpag4_img1');
                doc.addImage(cnvpag4_img1, 'PNG', 0.8, 0.9 ,3.2, 2.0);

                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFontType("bold");
                doc.text('BRAIN QUAD THEORY', 5.0, 1.0);

                const pag4text1 = document.getElementById('pag4text1');
                verticalOffset = 1.3;
                doc.setTextColor(0,0,0);
                pag4text1lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag4text1.innerText, 3.5);
                doc.text(4.5, verticalOffset + 12 / 72, pag4text1lines)

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 3.5, 7.95, 3.5);

                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("normal");
                doc.text('AHORA ANALIZAREMOS TU PUNTAJE', 0.3, 3.9);
                doc.setFontType("bold");
                doc.text('NÚCLEO …', 0.3, 4.2);
                doc.setFontSize(12);
                doc.setTextColor("#f98e00");
                doc.setFontType("normal");
                doc.text('TUS PUNTAJES', 3.5, 4.5);

                const cnvcomportamienton = document.getElementById('comportamienton');
                const imgcomportamienton = cnvcomportamienton.toDataURL('image/png',1.0);
                doc.addImage(imgcomportamienton, 'PNG', 2.3, 4.7, 3.7, 3.7);

                const pag4text2 = document.getElementById('pag4text2');
                verticalOffset = 9.0;
                doc.setTextColor(0,0,0);
                pag4text2lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag4text2.innerText, 3.5);
                doc.text(0.3, verticalOffset + 12 / 72, pag4text2lines)

                doc.setFontSize(10);
                doc.setTextColor("#0d8cee");
                doc.setFontType("bold");
                doc.text(4.6, 10.5, ptaz );
                doc.text(5.5, 10.5, ptve );
                doc.text(6.3, 10.5, ptro );
                doc.text(7.1, 10.5, ptam );


                const pag4imgnz = document.getElementById('pag4imgnz');
                doc.addImage(pag4imgnz, 'PNG', 4.5, 9.6, 0.7, 0.7);
                const pag4imgnv = document.getElementById('pag4imgnv');
                doc.addImage(pag4imgnv, 'PNG', 5.3, 9.6, 0.7, 0.7);
                const pag4imgnr = document.getElementById('pag4imgnr');
                doc.addImage(pag4imgnr, 'PNG', 6.1, 9.6, 0.7, 0.7);
                const pag4imgna = document.getElementById('pag4imgna');
                doc.addImage(pag4imgna, 'PNG', 6.9, 9.6, 0.7, 0.7);



                //------------- PAG 5 ---------------
                doc.addPage();
                doc.setPage(5);
                doc.setTextColor("#f98e00");
                doc.setFontSize(28);
                doc.setFontType("bold");
                doc.text('DESCRIPTOR DE CUADRANTES', 1.2, 1.0,{align: 'center'});
                doc.setFontSize(32);
                doc.text('SEGÚN TU PUNTAJE', 1.9, 1.6,{align: 'center'});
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
                doc.setFontType("bold");
                doc.text(pag5textaz.innerText, 1.3, 3.1);
                doc.text(pag5textam.innerText, 5.3, 3.1);

                const pag5textazdet = document.getElementById('pag5textazdet');
                verticalOffset = 3.9;
                doc.setTextColor(0,0,0);
                pag5textazdetlines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag5textazdet.innerText, 3.4);
                doc.text(0.4, verticalOffset + 12 / 72, pag5textazdetlines)

                const pag5textamdet = document.getElementById('pag5textamdet');
                verticalOffset = 3.9;
                doc.setTextColor(0,0,0);
                pag5textamdetlines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag5textamdet.innerText, 3.4);
                doc.text(4.4, verticalOffset + 12 / 72, pag5textamdetlines)

                //------------- PAG 6 ---------      ---------
                doc.addPage();
                doc.setPage(6);
                doc.setTextColor("#f98e00");
                doc.setFontSize(28);
                doc.setFontType("bold");
                doc.text('DESCRIPTOR DE CUADRANTES', 1.2, 1.0,{align: 'center'});
                doc.setFontSize(32);
                doc.text('SEGÚN TU PUNTAJE', 1.9, 1.6,{align: 'center'});
                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 2.1, 7.95, 2.1);
                doc.addImage(pag4imgnr, 'PNG', 0.4, 2.7, 0.7, 0.7);
                doc.addImage(pag4imgnv, 'PNG', 4.4, 2.7, 0.7, 0.7);

                doc.setLineWidth(0.01);
                doc.line(4.1, 2.2, 4.1, 8.4);

                const pag6textve = document.getElementById('pag5textve');
                const pag6textro = document.getElementById('pag5textro');
                doc.setFontSize(14);
                doc.setFontType("bold");
                doc.text(pag5textro.innerText, 1.3, 3.1);
                doc.text(pag5textve.innerText, 5.3, 3.1);

                const pag6textrodet = document.getElementById('pag6textrodet');
                verticalOffset = 3.9;
                doc.setTextColor(0,0,0);
                pag6textrodetlines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag6textrodet.innerText, 3.4);
                doc.text(0.4, verticalOffset + 12 / 72, pag6textrodetlines)

                const pag6textvedet = document.getElementById('pag6textvedet');
                verticalOffset = 3.9;
                doc.setTextColor(0,0,0);
                pag6textvedetlines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag6textvedet.innerText, 3.4);
                doc.text(4.4, verticalOffset + 12 / 72, pag6textvedetlines)

                // ------------------PAG 7 --------------------
                doc.addPage();
                doc.setPage(7);
                //-----Fila 1
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("normal");
                doc.text('LA OTRA CARA', 0.3, 0.9);
                doc.setFontType("bold");
                doc.text('DE TU CEREBRO', 0.3, 1.2);

                const pag7text1 = document.getElementById('pag7text1');
                doc.setTextColor(0,0,0);
                pag7text1lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag7text1.innerText, 4.2);
                verticalOffset = 1.5;
                doc.text(0.3, verticalOffset + 12 / 72, pag7text1lines)

                const cnvpag7_img1 = document.getElementById('cnvpag7_img1');
                doc.addImage(cnvpag7_img1, 'PNG', 5.3, 0.7, 2.4, 2.4);

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.025);
                doc.line(0.3, 3.1, 7.95, 3.1);

                // ---fila 2
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("normal");
                doc.text('AHORA ANALIZAREMOS TU PUNTAJE', 0.3, 3.5);
                doc.setFontType("bold");
                doc.text('CIRCUNSTANCIAL ...', 0.3, 3.8);
                doc.setFontSize(12);
                doc.setTextColor("#f98e00");
                doc.setFontType("normal");
                doc.text('COMPARATIVA PUNTAJE POR CUADRANTE', 2.4, 4.2);

                const cnvcomportamientoc = document.getElementById('comportamientoc');
                const imgcomportamientoc = cnvcomportamientoc.toDataURL('image/png',1.0);
                doc.addImage(imgcomportamientoc, 'PNG', 2.3, 4.8, 3.7, 3.7);

                const cnvpag7_leycomporc = document.getElementById('leyendacomportamientoc');
                doc.addImage(cnvpag7_leycomporc, 'PNG', 2.6, 8.5, 3.3, 0.3);

                const cnvpag7_leycompor = document.getElementById('leyendacomparativa');
                doc.addImage(cnvpag7_leycompor, 'PNG', 2.6, 8.7, 3.3, 0.3);

                // const cnvComAzul = document.getElementById('cnvComAzul');
                // doc.addImage(cnvComAzul, 'PNG', 0.1, 4.8, 2.1, 2.3);

                // const cnvComVerde = document.getElementById('cnvComVerde');
                // doc.addImage(cnvComVerde, 'PNG', 0.1, 6.7, 2.1, 2.3);

                // const cnvComAmarillo = document.getElementById('cnvComAmarillo');
                // doc.addImage(cnvComAmarillo, 'PNG', 6.1, 4.8, 2.1, 2.3);

                // const cnvComRojo = document.getElementById('cnvComRojo');
                // doc.addImage(cnvComRojo, 'PNG', 6.1, 6.7, 2.1, 2.3);



                // const cnvleyendacomparativa = document.getElementById('leyendacomportamientoc');
                // const imgleyendacomparativa = cnvleyendacomparativa.toDataURL('image/png',1.0);
                // doc.addImage(imgleyendacomparativa, 'PNG', 2.5, 4.4, 3.2, 0.4);

                const pag7text2 = document.getElementById('pag7text2');
                doc.setTextColor(0,0,0);
                pag7text2lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag7text2.innerText, 3.5);
                verticalOffset = 9.5;
                doc.text(0.3, verticalOffset + 12 / 72, pag7text2lines)

                doc.setFontSize(10);
                doc.setTextColor("#0d8cee");
                doc.setFontType("bold");
                doc.text(4.6, 10.5, ptcaz );
                doc.text(5.5, 10.5, ptcve );
                doc.text(6.3, 10.5, ptcro );
                doc.text(7.1, 10.5, ptcam );


                doc.addImage(pag4imgnz, 'PNG', 4.5, 9.6, 0.7, 0.7);
                doc.addImage(pag4imgnv, 'PNG', 5.3, 9.6, 0.7, 0.7);
                doc.addImage(pag4imgnr, 'PNG', 6.1, 9.6, 0.7, 0.7);
                doc.addImage(pag4imgna, 'PNG', 6.9, 9.6, 0.7, 0.7);


                //-----------------------PAGINA 8-----------------------------

                doc.addPage();
                doc.setPage(8);
                //-----Fila 1
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');

                doc.setFontType("bold");
                doc.text('PUNTAJE NÚCLEO vs PUNTAJE CIRCUNSTANCIAL', 1.4, 0.8);
                doc.text('MOVILIDADES DEL PERFIL', 0.3, 1.4);
                doc.text('EN MOMENTOS DE', 0.3, 1.7);
                doc.text('CRISIS O PRESIÓN', 0.3, 2.0);

                doc.setTextColor(0,0,0);
                doc.text('Q         U        A       D', 1.7, 3.0);
                doc.addImage(pag4imgnz, 'PNG', 1.5, 3.2, 0.5, 0.5);
                doc.addImage(pag4imgnv, 'PNG', 2.2, 3.2, 0.5, 0.5);
                doc.addImage(pag4imgnr, 'PNG', 2.9, 3.2, 0.5, 0.5);
                doc.addImage(pag4imgna, 'PNG', 3.5, 3.2, 0.5, 0.5);

                doc.setFontSize(8);
                doc.setFontType("normal");
                doc.text('NÚCLEO', 0.2, 4.3);
                doc.text('CIRCUNSTANCIAL', 0.2, 4.5);

                doc.setLineWidth(0.01);
                doc.line(1.4, 3.9, 4.0, 3.9);

                doc.setFontSize(9);
                doc.setFontType("bold");


                doc.text(ptaz, 1.6, 4.3);
                doc.text(ptve, 2.3, 4.3);
                doc.text(ptro, 3.0, 4.3);
                doc.text(ptam, 3.6, 4.3);

                doc.text(ptcaz, 1.6, 4.5);
                doc.text(ptcve, 2.3, 4.5);
                doc.text(ptcro, 3.0, 4.5);
                doc.text(ptcam, 3.6, 4.5);

                doc.setTextColor("#0d8cee");
                doc.text('DIFERENCIA', 0.2, 4.9);

                doc.setTextColor(0,0,0);
                verticalOffset = 4.7;
                const pag8dif1 = document.getElementById('pag8dif1');
                pag8dif1lines = doc.setFont('Arial')
                .setFontType("bold")
                .setFontSize(10)
                .splitTextToSize(pag8dif1.innerText, 3.0);

                const pag8dif2 = document.getElementById('pag8dif2');
                pag8dif2lines = doc.setFont('Arial')
                .setFontType("bold")
                .setFontSize(10)
                .splitTextToSize(pag8dif2.innerText, 3.0);

                const pag8dif3 = document.getElementById('pag8dif3');
                pag8dif3lines = doc.setFont('Arial')
                .setFontType("bold")
                .setFontSize(10)
                .splitTextToSize(pag8dif3.innerText, 3.0);

                const pag8dif4 = document.getElementById('pag8dif4');
                pag8dif4lines = doc.setFont('Arial')
                .setFontType("bold")
                .setFontSize(10)
                .splitTextToSize(pag8dif4.innerText, 3.0);

                doc.text(1.5, verticalOffset + 12 / 72, pag8dif1lines)
                doc.text(2.2, verticalOffset + 12 / 72, pag8dif2lines)
                doc.text(2.9, verticalOffset + 12 / 72, pag8dif3lines)
                doc.text(3.5, verticalOffset + 12 / 72, pag8dif4lines)


                const pag8text5 = document.getElementById('pag8text5');
                doc.setTextColor(0,0,0);
                pag8text5lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag8text5.innerText, 3.7);
                verticalOffset = 5.5;
                doc.text(0.2, verticalOffset + 12 / 72, pag8text5lines)

                doc.setFontSize(10);
                doc.setFontType("bold");
                doc.text('ANALICEMOS TU INTELIGENCIA EMOCIONAL:', 4.3, 2.7);

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.01);
                doc.line(4.1, 2.2, 4.1, 7.5);

                const pag8text1 = document.getElementById('pag8text1');
                doc.setTextColor(0,0,0);
                pag8text1lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag8text1.innerText, 3.0);
                verticalOffset = 3.0;
                doc.text(4.3, verticalOffset + 12 / 72, pag8text1lines)

                const pag8text2 = document.getElementById('pag8text2');
                doc.setTextColor(0,0,0);
                pag8text2lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag8text2.innerText, 3.0);
                verticalOffset = 4.5;
                doc.text(4.3, verticalOffset + 12 / 72, pag8text2lines)

                const pag8text3 = document.getElementById('pag8text3');
                doc.setTextColor(0,0,0);
                pag8text3lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag8text3.innerText, 3.0);
                verticalOffset = 6.0;
                doc.text(4.3, verticalOffset + 12 / 72, pag8text3lines)

                // doc.setTextColor("#0d8cee");
                // doc.setFontSize(10);
                // doc.setFontType("bold");
                // doc.text('MANEJO DEL MODELO CIRCUSTANCIAL', 0.3, 8.7);

                // const pag8text4 = document.getElementById('pag8text4');
                // doc.setTextColor(0,0,0);
                // pag8text4lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag8text4.innerText, 7.2);
                // verticalOffset = 9.0;
                // doc.text(0.5, verticalOffset + 12 / 72, pag8text4lines)

                //--------------------PAGINA 9----------------------------------

                doc.addPage();
                doc.setPage(9);
                //-----Fila 1
                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');

                doc.setFontType("bold");
                doc.text('FLUJO DEL PENSAMIENTO', 2.7, 0.8);
                doc.setFontType("normal");
                doc.setFontSize(12);
                doc.text('EN ESTA GRÁFICA PODRÁS DEFINIR CUÁL ES EL ESTILO NEUROCOGNITIVO', 1.0, 1.2);
                doc.text('QUE TU CEREBRO UTILIZA PARA CONSTRUIR LA REALIDAD', 1.7, 1.4);


                const cnvflujoPensamiento = document.getElementById('flujoPensamiento');
                const imgflujoPensamiento = cnvflujoPensamiento.toDataURL('image/png',1.0);
                doc.addImage(imgflujoPensamiento, 'PNG', 4.5, 1.9, 3.2, 3.2);

                // const cnvflujoLeyenda = document.getElementById('flujoLeyenda');
                // const imgflujoLeyenda = cnvflujoLeyenda.toDataURL('image/png',1.0);
                // doc.addImage(imgflujoLeyenda, 'PNG', 5.5, 1.9, 3.2, 3.2);

                const cnvflujoLeyenda = document.getElementById('flujoLeyenda');
                doc.addImage(cnvflujoLeyenda, 'PNG', 4.4, 5.2, 3.3, 0.3);

                const pag9text1 = document.getElementById('pag9text1');
                doc.setTextColor(0,0,0);
                pag9text1lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(10)
                .splitTextToSize(pag9text1.innerText, 3.7);
                verticalOffset = 1.8;
                doc.text(0.2, verticalOffset + 12 / 72, pag9text1lines)


                doc.setFontSize(16);
                doc.setTextColor("#f98e00");
                doc.setFont('Arial');
                doc.setFontType("bold");
                doc.text('TUS 8 INTELIGENCIAS', 2.8, 6.0);
                doc.setFontType("normal");
                doc.setFontSize(12);
                doc.text('CADA UNO DE TUS CUADRANTES SE DIVIDEN EN DOS INTELIGENCIAS.', 1.3, 6.2);
                doc.text('EN LA GRÁFICA LATERAL IZQUIERDA PUEDES DESCUBRIR TUS PUNTAJES EN CADA UNA DE ELLAS', 0.1, 6.4);

                const cnvpag9_inteligencias = document.getElementById('inteligenciascnv');
                doc.addImage(cnvpag9_inteligencias, 'PNG', 0.8, 6.8, 2.8, 2.8);

                const cnvpag9_leyendainteligencias = document.getElementById('leyendainteligencias');
                doc.addImage(cnvpag9_leyendainteligencias, 'PNG', 0.4, 10.0, 3.8, 1.0);

                doc.setDrawColor(13, 140, 238);
                doc.setLineWidth(0.01);
                doc.line(4.1, 6.5, 4.1, 11.2);

                const pag9img1 = document.getElementById('pag9img1');
                const pag9img2 = document.getElementById('pag9img2');
                const pag9img3 = document.getElementById('pag9img3');
                const pag9img4 = document.getElementById('pag9img4');
                const pag9img5 = document.getElementById('pag9img5');
                const pag9img6 = document.getElementById('pag9img6');
                const pag9img7 = document.getElementById('pag9img7');
                const pag9img8 = document.getElementById('pag9img8');

                doc.addImage(pag9img1, 'PNG', 4.2, 6.6, 0.4, 0.4);
                doc.addImage(pag9img2, 'PNG', 4.2, 7.2, 0.4, 0.4);
                doc.addImage(pag9img3, 'PNG', 4.2, 7.8, 0.4, 0.4);
                doc.addImage(pag9img4, 'PNG', 4.2, 8.4, 0.4, 0.4);
                doc.addImage(pag9img5, 'PNG', 4.2, 9.0, 0.4, 0.4);
                doc.addImage(pag9img6, 'PNG', 4.2, 9.6, 0.4, 0.4);
                doc.addImage(pag9img7, 'PNG', 4.2, 10.2, 0.4, 0.4);
                doc.addImage(pag9img8, 'PNG', 4.2, 10.9, 0.4, 0.4);

                doc.setTextColor(0,0,0);

                const txtinteligencia1 = document.getElementById('txtinteligencia1');
                verticalOffset = 6.6;
                txtinteligencia11lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia1.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia11lines)

                const txtinteligencia2 = document.getElementById('txtinteligencia2');
                verticalOffset = 7.2;
                txtinteligencia12lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia2.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia12lines)

                const txtinteligencia3 = document.getElementById('txtinteligencia3');
                verticalOffset = 7.8;
                txtinteligencia13lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia3.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia13lines)

                const txtinteligencia4 = document.getElementById('txtinteligencia4');
                verticalOffset = 8.4;
                txtinteligencia4lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia4.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia4lines)


                const txtinteligencia5 = document.getElementById('txtinteligencia5');
                verticalOffset = 9.0;
                txtinteligencia5lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia5.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia5lines)

                const txtinteligencia6 = document.getElementById('txtinteligencia6');
                verticalOffset = 9.6;
                txtinteligencia6lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia6.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia6lines)

                const txtinteligencia7 = document.getElementById('txtinteligencia7');
                verticalOffset = 10.2;
                txtinteligencia7lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia7.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia7lines)

                const txtinteligencia8 = document.getElementById('txtinteligencia8');
                verticalOffset = 10.8;
                txtinteligencia8lines = doc.setFont('Arial')
                .setFontType("normal")
                .setFontSize(9)
                .splitTextToSize(txtinteligencia8.innerText, 3.2);
                doc.text(4.7, verticalOffset + 12 / 72, txtinteligencia8lines)

                // //-----------------------PAGINA 10-----------------------------

                // doc.addPage();
                // doc.setPage(10);
                // //-----Fila 1
                // doc.setFontSize(22);
                // doc.setTextColor("#0d8cee");
                // doc.setFont('Arial');

                // doc.setFontType("bold");
                // doc.text('TU CÓDIGO DE PERFIL', 0.5, 0.9);

                // doc.setTextColor(0,0,0);
                // const pag10Text1 = document.getElementById('pag10Text1');
                // verticalOffset = 1.0;
                // pag10Text1lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag10Text1.innerText, 3.4);
                // doc.text(0.5, verticalOffset + 12 / 72, pag10Text1lines)

                // doc.addImage(pag4imgnz, 'PNG', 4.5, 1.1, 0.8, 0.8);
                // doc.addImage(pag4imgnv, 'PNG', 5.4, 1.1, 0.8, 0.8);
                // doc.addImage(pag4imgnr, 'PNG', 6.3, 1.1, 0.8, 0.8);
                // doc.addImage(pag4imgna, 'PNG', 7.2, 1.1, 0.8, 0.8);

                // doc.setFontSize(14);
                // doc.setTextColor("#0d8cee");
                // doc.setFontType("bold");
                // doc.text(4.6, 2.1, ptaz );
                // doc.text(5.6, 2.1, ptve );
                // doc.text(6.5, 2.1, ptro );
                // doc.text(7.4, 2.1, ptam );

                // const cnvpag10_cod1Azul = document.getElementById('cod1Azul');
                // doc.addImage(cnvpag10_cod1Azul, 'PNG', 0.6, 3.0, 3.0, 1.5);

                // const cnvpag10_cod1Verde = document.getElementById('cod1Verde');
                // doc.addImage(cnvpag10_cod1Verde, 'PNG', 0.6, 5.0, 3.0, 1.5);

                // const cnvpag10_cod1Rojo = document.getElementById('cod1Rojo');
                // doc.addImage(cnvpag10_cod1Rojo, 'PNG', 0.6, 7.0, 3.0, 1.5);

                // const cnvpag10_cod1Amarillo = document.getElementById('cod1Amarillo');
                // doc.addImage(cnvpag10_cod1Amarillo, 'PNG', 0.6, 9.0, 3.0, 1.5);

                // doc.setTextColor(0,0,0);
                // const pag10_codaz = document.getElementById('pag10_codaz');
                // verticalOffset = 3.2;
                // pag10_codazlines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag10_codaz.innerText, 3.4);
                // doc.text(4.5, verticalOffset + 12 / 72, pag10_codazlines)

                // doc.setTextColor(0,0,0);
                // const pag10_codve = document.getElementById('pag10_codve');
                // verticalOffset = 5.2;
                // pag10_codvelines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag10_codve.innerText, 3.4);
                // doc.text(4.5, verticalOffset + 12 / 72, pag10_codvelines)

                // doc.setTextColor(0,0,0);
                // const pag10_codro = document.getElementById('pag10_codro');
                // verticalOffset = 7.2;
                // pag10_codrolines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag10_codro.innerText, 3.4);
                // doc.text(4.5, verticalOffset + 12 / 72, pag10_codrolines)

                // doc.setTextColor(0,0,0);
                // const pag10_codam = document.getElementById('pag10_codam');
                // verticalOffset = 9.2;
                // pag10_codamlines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag10_codam.innerText, 3.4);
                // doc.text(4.5, verticalOffset + 12 / 72, pag10_codamlines)


                // //-----------------------PAGINA 11-----------------------------

                // doc.addPage();
                // doc.setPage(11);
                // //-----Fila 1
                // doc.setFontSize(22);
                // doc.setTextColor("#000");
                // doc.setFont('Arial');



                // doc.setFontType("bold");
                // doc.text('CÓDIGO CEREBRAL', 0.5, 0.9);

                // doc.setTextColor("#f4bc00");
                // doc.setFontType("bold");
                // doc.text(codce,5.5, 0.9 );

                // // Cuadro Inicial
                // doc.setFillColor(0,0,0);
                // doc.rect(0.5, 1.3, 1.9, 1.6, 'F');

                // // Primera Fila
                // doc.setFillColor(0,0,0);
                // doc.rect(0.5, 3.3, 2.3, 0.6, 'F');

                // doc.setFillColor(0,0,0);
                // doc.rect(3.0, 3.3, 2.3, 0.6, 'F');

                // doc.setFillColor(0,0,0);
                // doc.rect(5.5, 3.3, 2.3, 0.6, 'F');


                // // Segunda Fila
                // doc.setFillColor(0,0,0);
                // doc.rect(0.5, 6.2, 2.3, 0.6, 'F');

                // doc.setFillColor(0,0,0);
                // doc.rect(3.0, 6.2, 2.3, 0.6, 'F');

                // doc.setFillColor(0,0,0);
                // doc.rect(5.5, 6.2, 2.3, 0.6, 'F');

                // // Cuadro Final
                // doc.setFillColor(0,0,0);
                // doc.rect(0.5, 9.1, 1.9, 1.6, 'F');

                // doc.setFontSize(12);
                // doc.setTextColor(255, 255, 255);
                // doc.text('CARACTERÍSTICAS',0.6, 2.2 );

                // //doc.setTextColor(0,0,0);
                // doc.text('PROFESIONES',0.6, 3.7 );
                // doc.text('MOTIVACIÓN',3.1, 3.7 );
                // doc.text('COMUNICACIÓN',5.6, 3.7 );

                // doc.text('RESOLUCIÓN',0.6, 6.5 );
                // doc.text('DE PROBLEMAS',0.6, 6.7 );

                // doc.text('TOMA DE DECISIONES',3.1, 6.6 );

                // doc.text('NO TOMARÁ',5.6, 6.5 );
                // doc.text('EN CUENTA',5.6, 6.7 );

                // doc.text('TEORÍAS',0.6, 9.4 );
                // doc.text('NEUROCIENTÍFICAS',0.6, 9.6 );
                // doc.text('QUE SUSTENTAN',0.6, 9.8 );
                // doc.text('AVRA',0.6, 10.0 );


                // doc.setTextColor(0,0,0);
                // const pag11_text1 = document.getElementById('pag11_text1');
                // verticalOffset = 1.3;
                // pag11_text1_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text1.innerText, 4.5);
                // doc.text(2.7, verticalOffset + 12 / 72, pag11_text1_lines)


                // const pag11_text2 = document.getElementById('pag11_text2');
                // verticalOffset = 4.1;
                // pag11_text2_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text2.innerText, 2.1);
                // doc.text(0.6, verticalOffset + 12 / 72, pag11_text2_lines)

                // const pag11_text3 = document.getElementById('pag11_text3');
                // verticalOffset = 4.1;
                // pag11_text3_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text3.innerText, 2.1);
                // doc.text(3.1, verticalOffset + 12 / 72, pag11_text3_lines)

                // const pag11_text4 = document.getElementById('pag11_text4');
                // verticalOffset = 4.1;
                // pag11_text4_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text4.innerText, 2.1);
                // doc.text(5.6, verticalOffset + 12 / 72, pag11_text4_lines)


                // const pag11_text5 = document.getElementById('pag11_text5');
                // verticalOffset = 7.0;
                // pag11_text5_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text5.innerText, 2.1);
                // doc.text(0.6, verticalOffset + 12 / 72, pag11_text5_lines)

                // const pag11_text6 = document.getElementById('pag11_text6');
                // verticalOffset = 7.0;
                // pag11_text6_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text6.innerText, 2.1);
                // doc.text(3.1, verticalOffset + 12 / 72, pag11_text6_lines)


                // const pag11_text7 = document.getElementById('pag11_text7');
                // verticalOffset = 7.0;
                // pag11_text7_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text7.innerText, 2.1);
                // doc.text(5.6, verticalOffset + 12 / 72, pag11_text7_lines)

                // const pag11_text8 = document.getElementById('pag11_text8');
                // verticalOffset = 9.3;
                // pag11_text8_lines = doc.setFont('Arial')
                // .setFontType("normal")
                // .setFontSize(10)
                // .splitTextToSize(pag11_text8.innerText, 4.5);
                // doc.text(2.7, verticalOffset + 12 / 72, pag11_text8_lines)






                // // -------------------PAG 12  - contra PORTADA------------------

                //  doc.addPage();

                //  doc.setPage(12);
                //  var imgcP = new Image();
                //  const cnvconpor = document.getElementById('contraportadarep');
                //  imgcP.src = cnvconpor.src;


                //  doc.addImage(cnvconpor, 'PNG', 0.0,0.3,8.5, 11);


               var namefile = 'QUAD_' + nombreCompleto + '_' + fechareporte
               namefile = namefile.replace(' ','_')
               namefile = namefile.replace(' ','_')
               namefile = namefile.replace(' ','_')
               namefile = namefile.replace(' ','_')
               doc.save(namefile);

}
