# Scripts de geração de assets

Rodar a partir da raiz do projeto (Python 3 + Pillow). Não são enviados no deploy.

- `gerar-assets.py` — recortes/otimização das fotos de `brand/`, logos, símbolo, favicon e curvas de nível (`assets/img/`).
  Uso: `python3 tools/gerar-assets.py` (caminhos fixos no topo do script: ajuste `ROOT` se necessário).
- `gerar-calcario-po.py` — arte vetorial do símbolo em calcário em pó (`assets/img/calcario-po.svg`).
  Uso: `python3 tools/gerar-calcario-po.py .`
- `gerar-mapa.py` — divisas estaduais e mapinha do Brasil do mapa logístico (`inc/mapa-divisas.svg`, `inc/mapa-brasil.svg`),
  a partir da malha de UFs do IBGE. Baixe a malha antes:

  ```bash
  mkdir -p /tmp/ibge && for q in minima intermediaria; do curl -s -o /tmp/ibge/br-$q.json "https://servicodados.ibge.gov.br/api/v3/malhas/paises/BR?formato=application/vnd.geo%2Bjson&qualidade=$q&intrarregiao=UF"; done
  python3 tools/gerar-mapa.py /tmp/ibge inc
  ```

  A escala e o centro (`SCALE`, `CX`, `CY`) precisam bater com `$mapScale`, `$mapCx` e `$mapCy` no `index.php`.
