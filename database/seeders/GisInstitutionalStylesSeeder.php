<?php

namespace Database\Seeders;

use App\Models\GisStyle;
use Illuminate\Database\Seeder;

class GisInstitutionalStylesSeeder extends Seeder
{
    public function run(): void
    {
        $styles = [
            [
                'code' => 'sirgre_hydro_blue',
                'name' => 'Hydro Bleu Institutionnel',
                'description' => 'Style institutionnel pour reseau hydrographique et bassins.',
                'geometry_type' => 'GEOMETRY',
                'sld_content' => $this->hydroBlueSld(),
                'preview_config' => ['stroke' => '#0D6EFD', 'fill' => '#89C2FF'],
                'is_default' => true,
            ],
            [
                'code' => 'sirgre_risk_gradient',
                'name' => 'Risques Degrade',
                'description' => 'Style severite risques (1-5) en degrade jaune-rouge.',
                'geometry_type' => 'POLYGON',
                'sld_content' => $this->riskGradientSld(),
                'preview_config' => ['field' => 'severity', 'palette' => ['#FFF3BF', '#F03E3E']],
                'is_default' => false,
            ],
            [
                'code' => 'sirgre_station',
                'name' => 'Stations Hydrometriques',
                'description' => 'Symbole point bleu avec etiquette du code station.',
                'geometry_type' => 'POINT',
                'sld_content' => $this->stationSymbolSld(),
                'preview_config' => ['marker' => 'circle', 'color' => '#1C7ED6'],
                'is_default' => true,
            ],
            [
                'code' => 'sirgre_infrastructure',
                'name' => 'Ouvrages Hydrauliques',
                'description' => 'Symbole carre pour barrages, prises et stations de pompage.',
                'geometry_type' => 'POINT',
                'sld_content' => $this->infrastructureSymbolSld(),
                'preview_config' => ['marker' => 'square', 'color' => '#E67700'],
                'is_default' => true,
            ],
        ];

        foreach ($styles as $payload) {
            $style = GisStyle::updateOrCreate(
                ['code' => $payload['code']],
                [
                    'name' => $payload['name'],
                    'description' => $payload['description'],
                    'geometry_type' => $payload['geometry_type'],
                    'sld_content' => $payload['sld_content'],
                    'preview_config' => $payload['preview_config'],
                    'is_default' => $payload['is_default'],
                    'is_active' => true,
                ]
            );

            $latest = $style->versions()->latest('version')->first();
            $currentHash = hash('sha256', $style->sld_content);
            if (!$latest || $latest->hash !== $currentHash) {
                $style->createVersion(null, [
                    'action' => 'seed',
                    'seed' => self::class,
                ]);
            }
        }
    }

    private function hydroBlueSld(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<StyledLayerDescriptor version="1.0.0"
  xmlns="http://www.opengis.net/sld"
  xmlns:ogc="http://www.opengis.net/ogc"
  xmlns:xlink="http://www.w3.org/1999/xlink"
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <NamedLayer>
    <Name>sirgre_hydro_blue</Name>
    <UserStyle>
      <Title>Hydro Bleu</Title>
      <FeatureTypeStyle>
        <Rule>
          <Title>Hydro Line</Title>
          <LineSymbolizer>
            <Stroke>
              <CssParameter name="stroke">#0D6EFD</CssParameter>
              <CssParameter name="stroke-width">2</CssParameter>
            </Stroke>
          </LineSymbolizer>
        </Rule>
        <Rule>
          <Title>Hydro Polygon</Title>
          <PolygonSymbolizer>
            <Fill>
              <CssParameter name="fill">#89C2FF</CssParameter>
              <CssParameter name="fill-opacity">0.45</CssParameter>
            </Fill>
            <Stroke>
              <CssParameter name="stroke">#0B5ED7</CssParameter>
              <CssParameter name="stroke-width">1</CssParameter>
            </Stroke>
          </PolygonSymbolizer>
        </Rule>
      </FeatureTypeStyle>
    </UserStyle>
  </NamedLayer>
</StyledLayerDescriptor>
XML;
    }

    private function riskGradientSld(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<StyledLayerDescriptor version="1.0.0"
  xmlns="http://www.opengis.net/sld"
  xmlns:ogc="http://www.opengis.net/ogc"
  xmlns:xlink="http://www.w3.org/1999/xlink"
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <NamedLayer>
    <Name>sirgre_risk_gradient</Name>
    <UserStyle>
      <Title>Risque Degrade</Title>
      <FeatureTypeStyle>
        <Rule>
          <Title>Severite 1</Title>
          <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>severity</ogc:PropertyName><ogc:Literal>1</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
          <PolygonSymbolizer><Fill><CssParameter name="fill">#FFF3BF</CssParameter><CssParameter name="fill-opacity">0.6</CssParameter></Fill><Stroke><CssParameter name="stroke">#F08C00</CssParameter><CssParameter name="stroke-width">0.7</CssParameter></Stroke></PolygonSymbolizer>
        </Rule>
        <Rule>
          <Title>Severite 2</Title>
          <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>severity</ogc:PropertyName><ogc:Literal>2</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
          <PolygonSymbolizer><Fill><CssParameter name="fill">#FFE066</CssParameter><CssParameter name="fill-opacity">0.65</CssParameter></Fill><Stroke><CssParameter name="stroke">#F08C00</CssParameter><CssParameter name="stroke-width">0.8</CssParameter></Stroke></PolygonSymbolizer>
        </Rule>
        <Rule>
          <Title>Severite 3</Title>
          <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>severity</ogc:PropertyName><ogc:Literal>3</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
          <PolygonSymbolizer><Fill><CssParameter name="fill">#FFC078</CssParameter><CssParameter name="fill-opacity">0.7</CssParameter></Fill><Stroke><CssParameter name="stroke">#E8590C</CssParameter><CssParameter name="stroke-width">1</CssParameter></Stroke></PolygonSymbolizer>
        </Rule>
        <Rule>
          <Title>Severite 4</Title>
          <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>severity</ogc:PropertyName><ogc:Literal>4</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
          <PolygonSymbolizer><Fill><CssParameter name="fill">#FF922B</CssParameter><CssParameter name="fill-opacity">0.75</CssParameter></Fill><Stroke><CssParameter name="stroke">#D9480F</CssParameter><CssParameter name="stroke-width">1.1</CssParameter></Stroke></PolygonSymbolizer>
        </Rule>
        <Rule>
          <Title>Severite 5</Title>
          <ogc:Filter><ogc:PropertyIsEqualTo><ogc:PropertyName>severity</ogc:PropertyName><ogc:Literal>5</ogc:Literal></ogc:PropertyIsEqualTo></ogc:Filter>
          <PolygonSymbolizer><Fill><CssParameter name="fill">#F03E3E</CssParameter><CssParameter name="fill-opacity">0.8</CssParameter></Fill><Stroke><CssParameter name="stroke">#C92A2A</CssParameter><CssParameter name="stroke-width">1.2</CssParameter></Stroke></PolygonSymbolizer>
        </Rule>
      </FeatureTypeStyle>
    </UserStyle>
  </NamedLayer>
</StyledLayerDescriptor>
XML;
    }

    private function stationSymbolSld(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<StyledLayerDescriptor version="1.0.0"
  xmlns="http://www.opengis.net/sld"
  xmlns:ogc="http://www.opengis.net/ogc"
  xmlns:xlink="http://www.w3.org/1999/xlink"
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <NamedLayer>
    <Name>sirgre_station</Name>
    <UserStyle>
      <Title>Stations</Title>
      <FeatureTypeStyle>
        <Rule>
          <PointSymbolizer>
            <Graphic>
              <Mark>
                <WellKnownName>circle</WellKnownName>
                <Fill><CssParameter name="fill">#1C7ED6</CssParameter></Fill>
                <Stroke><CssParameter name="stroke">#FFFFFF</CssParameter><CssParameter name="stroke-width">1.2</CssParameter></Stroke>
              </Mark>
              <Size>10</Size>
            </Graphic>
          </PointSymbolizer>
          <TextSymbolizer>
            <Label><ogc:PropertyName>code</ogc:PropertyName></Label>
            <Font>
              <CssParameter name="font-family">Verdana</CssParameter>
              <CssParameter name="font-size">10</CssParameter>
              <CssParameter name="font-style">normal</CssParameter>
              <CssParameter name="font-weight">bold</CssParameter>
            </Font>
            <LabelPlacement><PointPlacement><AnchorPoint><AnchorPointX>0.5</AnchorPointX><AnchorPointY>0</AnchorPointY></AnchorPoint><Displacement><DisplacementX>0</DisplacementX><DisplacementY>8</DisplacementY></Displacement></PointPlacement></LabelPlacement>
            <Fill><CssParameter name="fill">#0B3D91</CssParameter></Fill>
            <Halo><Radius>1</Radius><Fill><CssParameter name="fill">#FFFFFF</CssParameter></Fill></Halo>
          </TextSymbolizer>
        </Rule>
      </FeatureTypeStyle>
    </UserStyle>
  </NamedLayer>
</StyledLayerDescriptor>
XML;
    }

    private function infrastructureSymbolSld(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<StyledLayerDescriptor version="1.0.0"
  xmlns="http://www.opengis.net/sld"
  xmlns:ogc="http://www.opengis.net/ogc"
  xmlns:xlink="http://www.w3.org/1999/xlink"
  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <NamedLayer>
    <Name>sirgre_infrastructure</Name>
    <UserStyle>
      <Title>Ouvrages</Title>
      <FeatureTypeStyle>
        <Rule>
          <PointSymbolizer>
            <Graphic>
              <Mark>
                <WellKnownName>square</WellKnownName>
                <Fill><CssParameter name="fill">#E67700</CssParameter></Fill>
                <Stroke><CssParameter name="stroke">#FFFFFF</CssParameter><CssParameter name="stroke-width">1.1</CssParameter></Stroke>
              </Mark>
              <Size>11</Size>
            </Graphic>
          </PointSymbolizer>
        </Rule>
      </FeatureTypeStyle>
    </UserStyle>
  </NamedLayer>
</StyledLayerDescriptor>
XML;
    }
}
