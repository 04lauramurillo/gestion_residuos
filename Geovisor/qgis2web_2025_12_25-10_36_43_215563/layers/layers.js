ol.proj.proj4.register(proj4);
//ol.proj.get("EPSG:9377").setExtent([4612452.754796, 1934817.808126, 4615090.358539, 1938135.449793]);
var wms_layers = [];


        var lyr_GoogleSatelliteHybrid_0 = new ol.layer.Tile({
            'title': 'Google Satellite Hybrid',
            'type':'base',
            'opacity': 0.927000,
            
            
            source: new ol.source.XYZ({
            attributions: ' ',
                url: 'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}'
            })
        });
var format_comuna_1 = new ol.format.GeoJSON();
var features_comuna_1 = format_comuna_1.readFeatures(json_comuna_1, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_comuna_1 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_comuna_1.addFeatures(features_comuna_1);
var lyr_comuna_1 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_comuna_1, 
                style: style_comuna_1,
                popuplayertitle: 'comuna',
                interactive: true,
                title: '<img src="styles/legend/comuna_1.png" /> comuna'
            });
var format_Barriosconmayorcantidaddereportes_2 = new ol.format.GeoJSON();
var features_Barriosconmayorcantidaddereportes_2 = format_Barriosconmayorcantidaddereportes_2.readFeatures(json_Barriosconmayorcantidaddereportes_2, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_Barriosconmayorcantidaddereportes_2 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_Barriosconmayorcantidaddereportes_2.addFeatures(features_Barriosconmayorcantidaddereportes_2);
var lyr_Barriosconmayorcantidaddereportes_2 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_Barriosconmayorcantidaddereportes_2, 
                style: style_Barriosconmayorcantidaddereportes_2,
                popuplayertitle: 'Barrios con mayor cantidad de reportes',
                interactive: true,
    title: 'Barrios con mayor cantidad de reportes<br />\
    <img src="styles/legend/Barriosconmayorcantidaddereportes_2_0.png" /> 0 - 1 Reportes de puntos de Arrojo Clandestino por Barrio <br />\
    <img src="styles/legend/Barriosconmayorcantidaddereportes_2_1.png" /> 1 - 3 Reportes de Puntos de Arrojo Clandestino por Barrio <br />\
    <img src="styles/legend/Barriosconmayorcantidaddereportes_2_2.png" /> 3 - 5 Reportes de Puntos de Arrojo Clandestino por Barrio <br />\
    <img src="styles/legend/Barriosconmayorcantidaddereportes_2_3.png" /> 5 - 6 Reportes de Puntos de Arrojo Clandestino por Barrio <br />\
    <img src="styles/legend/Barriosconmayorcantidaddereportes_2_4.png" /> 6 - 8 Reportes de Puntos de Arrojo Clandestino por Barrio <br />' });
var format_via_3 = new ol.format.GeoJSON();
var features_via_3 = format_via_3.readFeatures(json_via_3, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_via_3 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_via_3.addFeatures(features_via_3);
var lyr_via_3 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_via_3, 
                style: style_via_3,
                popuplayertitle: 'via',
                interactive: true,
                title: '<img src="styles/legend/via_3.png" /> via'
            });
var format_barrio_4 = new ol.format.GeoJSON();
var features_barrio_4 = format_barrio_4.readFeatures(json_barrio_4, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_barrio_4 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_barrio_4.addFeatures(features_barrio_4);
var lyr_barrio_4 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_barrio_4, 
                style: style_barrio_4,
                popuplayertitle: 'barrio',
                interactive: true,
                title: '<img src="styles/legend/barrio_4.png" /> barrio'
            });
var format_pto_arrojo_clandestino_5 = new ol.format.GeoJSON();
var features_pto_arrojo_clandestino_5 = format_pto_arrojo_clandestino_5.readFeatures(json_pto_arrojo_clandestino_5, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_pto_arrojo_clandestino_5 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_pto_arrojo_clandestino_5.addFeatures(features_pto_arrojo_clandestino_5);
var lyr_pto_arrojo_clandestino_5 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_pto_arrojo_clandestino_5, 
                style: style_pto_arrojo_clandestino_5,
                popuplayertitle: 'pto_arrojo_clandestino',
                interactive: true,
                title: '<img src="styles/legend/pto_arrojo_clandestino_5.png" /> pto_arrojo_clandestino'
            });
var format_pto_almacenamiento_colectivo_rsu_6 = new ol.format.GeoJSON();
var features_pto_almacenamiento_colectivo_rsu_6 = format_pto_almacenamiento_colectivo_rsu_6.readFeatures(json_pto_almacenamiento_colectivo_rsu_6, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_pto_almacenamiento_colectivo_rsu_6 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_pto_almacenamiento_colectivo_rsu_6.addFeatures(features_pto_almacenamiento_colectivo_rsu_6);
var lyr_pto_almacenamiento_colectivo_rsu_6 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_pto_almacenamiento_colectivo_rsu_6, 
                style: style_pto_almacenamiento_colectivo_rsu_6,
                popuplayertitle: 'pto_almacenamiento_colectivo_rsu',
                interactive: true,
                title: '<img src="styles/legend/pto_almacenamiento_colectivo_rsu_6.png" /> pto_almacenamiento_colectivo_rsu'
            });
var format_empresa_7 = new ol.format.GeoJSON();
var features_empresa_7 = format_empresa_7.readFeatures(json_empresa_7, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:9377'});
var jsonSource_empresa_7 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_empresa_7.addFeatures(features_empresa_7);
var lyr_empresa_7 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_empresa_7, 
                style: style_empresa_7,
                popuplayertitle: 'empresa',
                interactive: true,
                title: '<img src="styles/legend/empresa_7.png" /> empresa'
            });

lyr_GoogleSatelliteHybrid_0.setVisible(true);lyr_comuna_1.setVisible(true);lyr_Barriosconmayorcantidaddereportes_2.setVisible(true);lyr_via_3.setVisible(true);lyr_barrio_4.setVisible(true);lyr_pto_arrojo_clandestino_5.setVisible(true);lyr_pto_almacenamiento_colectivo_rsu_6.setVisible(true);lyr_empresa_7.setVisible(true);
var layersList = [lyr_GoogleSatelliteHybrid_0,lyr_comuna_1,lyr_Barriosconmayorcantidaddereportes_2,lyr_via_3,lyr_barrio_4,lyr_pto_arrojo_clandestino_5,lyr_pto_almacenamiento_colectivo_rsu_6,lyr_empresa_7];
lyr_comuna_1.set('fieldAliases', {'id_comuna': 'id_comuna', 'nombrecomu': 'nombrecomu', 'numerocomu': 'numerocomu', 'area': 'area', 'id_empresa_fk': 'id_empresa_fk', });
lyr_Barriosconmayorcantidaddereportes_2.set('fieldAliases', {'id_barrio': 'id_barrio', 'nombre_barrio': 'nombre_barrio', 'total_ptos_arrojo': 'total_ptos_arrojo', });
lyr_via_3.set('fieldAliases', {'id_via': 'id_via', 'tipo': 'tipo', 'nombre_via': 'nombre_via', 'longitud': 'longitud', 'id_comuna_fk': 'id_comuna_fk', 'source': 'source', 'target': 'target', });
lyr_barrio_4.set('fieldAliases', {'id_barrio': 'id_barrio', 'nombre_barrio': 'nombre_barrio', 'area': 'area', 'id_comuna_fk': 'id_comuna_fk', });
lyr_pto_arrojo_clandestino_5.set('fieldAliases', {'id_pto_arrojo_clandestino': 'id_pto_arrojo_clandestino', 'estado': 'estado', 'nombre_barrio': 'nombre_barrio', 'ubicacion': 'ubicacion', 'activo': 'activo', 'estado_imagen': 'estado_imagen', 'descripcion': 'descripcion', });
lyr_pto_almacenamiento_colectivo_rsu_6.set('fieldAliases', {'id_pto_almacenamiento_colectivo_rsu': 'id_pto_almacenamiento_colectivo_rsu', 'barrio_pto_almacenamiento': 'barrio_pto_almacenamiento', 'ubicacion': 'ubicacion', 'tipo': 'tipo', 'id_comuna_fk': 'id_comuna_fk', });
lyr_empresa_7.set('fieldAliases', {'id_empresa': 'id_empresa', 'nombre': 'nombre', 'contacto': 'contacto', 'ubicacion': 'ubicacion', 'zona_cobertura': 'zona_cobertura', });
lyr_comuna_1.set('fieldImages', {'id_comuna': 'TextEdit', 'nombrecomu': 'TextEdit', 'numerocomu': 'TextEdit', 'area': 'TextEdit', 'id_empresa_fk': 'Range', });
lyr_Barriosconmayorcantidaddereportes_2.set('fieldImages', {'id_barrio': 'Range', 'nombre_barrio': 'TextEdit', 'total_ptos_arrojo': 'TextEdit', });
lyr_via_3.set('fieldImages', {'id_via': 'TextEdit', 'tipo': 'TextEdit', 'nombre_via': 'TextEdit', 'longitud': 'TextEdit', 'id_comuna_fk': 'Range', 'source': 'Range', 'target': 'Range', });
lyr_barrio_4.set('fieldImages', {'id_barrio': 'TextEdit', 'nombre_barrio': 'TextEdit', 'area': 'TextEdit', 'id_comuna_fk': 'Range', });
lyr_pto_arrojo_clandestino_5.set('fieldImages', {'id_pto_arrojo_clandestino': 'TextEdit', 'estado': 'TextEdit', 'nombre_barrio': 'TextEdit', 'ubicacion': 'TextEdit', 'activo': 'TextEdit', 'estado_imagen': 'TextEdit', 'descripcion': 'TextEdit', });
lyr_pto_almacenamiento_colectivo_rsu_6.set('fieldImages', {'id_pto_almacenamiento_colectivo_rsu': 'TextEdit', 'barrio_pto_almacenamiento': 'TextEdit', 'ubicacion': 'TextEdit', 'tipo': 'TextEdit', 'id_comuna_fk': 'Range', });
lyr_empresa_7.set('fieldImages', {'id_empresa': '', 'nombre': '', 'contacto': '', 'ubicacion': '', 'zona_cobertura': '', });
lyr_comuna_1.set('fieldLabels', {'id_comuna': 'hidden field', 'nombrecomu': 'inline label - visible with data', 'numerocomu': 'inline label - visible with data', 'area': 'hidden field', 'id_empresa_fk': 'hidden field', });
lyr_Barriosconmayorcantidaddereportes_2.set('fieldLabels', {'id_barrio': 'inline label - visible with data', 'nombre_barrio': 'inline label - visible with data', 'total_ptos_arrojo': 'inline label - visible with data', });
lyr_via_3.set('fieldLabels', {'id_via': 'hidden field', 'tipo': 'inline label - visible with data', 'nombre_via': 'inline label - visible with data', 'longitud': 'hidden field', 'id_comuna_fk': 'hidden field', 'source': 'header label - always visible', 'target': 'hidden field', });
lyr_barrio_4.set('fieldLabels', {'id_barrio': 'hidden field', 'nombre_barrio': 'inline label - visible with data', 'area': 'hidden field', 'id_comuna_fk': 'hidden field', });
lyr_pto_arrojo_clandestino_5.set('fieldLabels', {'id_pto_arrojo_clandestino': 'hidden field', 'estado': 'inline label - visible with data', 'nombre_barrio': 'inline label - visible with data', 'ubicacion': 'inline label - visible with data', 'activo': 'hidden field', 'estado_imagen': 'hidden field', 'descripcion': 'hidden field', });
lyr_pto_almacenamiento_colectivo_rsu_6.set('fieldLabels', {'id_pto_almacenamiento_colectivo_rsu': 'no label', 'barrio_pto_almacenamiento': 'no label', 'ubicacion': 'no label', 'tipo': 'no label', 'id_comuna_fk': 'no label', });
lyr_empresa_7.set('fieldLabels', {'id_empresa': 'inline label - always visible', 'nombre': 'inline label - visible with data', 'contacto': 'inline label - visible with data', 'ubicacion': 'hidden field', 'zona_cobertura': 'hidden field', });
lyr_empresa_7.on('precompose', function(evt) {
    evt.context.globalCompositeOperation = 'normal';
});