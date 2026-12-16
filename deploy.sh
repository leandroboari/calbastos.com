#!/usr/bin/env bash
#
# Deploy do site por SSH usando rsync.
#
# Uso:
#   ./deploy.sh            # envia os arquivos para o servidor
#   ./deploy.sh --dry-run  # mostra o que seria enviado, sem alterar nada
#
# Configuração: copie .deploy.env.example para .deploy.env e preencha.
# O config.inc.php NUNCA é enviado: crie-o uma vez no servidor
# (a partir do config.example.inc.php).

set -euo pipefail

cd "$(dirname "$0")"

if [[ ! -f .deploy.env ]]; then
	echo "Erro: .deploy.env não encontrado. Copie .deploy.env.example para .deploy.env e preencha." >&2
	exit 1
fi
# shellcheck source=/dev/null
source .deploy.env

: "${DEPLOY_HOST:?Defina DEPLOY_HOST no .deploy.env (ex.: usuario@servidor.com.br)}"
: "${DEPLOY_PATH:?Defina DEPLOY_PATH no .deploy.env (ex.: ~/public_html)}"
DEPLOY_PORT="${DEPLOY_PORT:-22}"
REMOTE_COMPOSER="${REMOTE_COMPOSER:-yes}"

DRY_RUN=""
if [[ "${1:-}" == "--dry-run" || "${1:-}" == "-n" ]]; then
	DRY_RUN="--dry-run"
	echo ">> Modo simulação (nada será alterado no servidor)"
fi

SSH="ssh -p $DEPLOY_PORT"

# Avisa sobre alterações não commitadas (o deploy envia a árvore de trabalho atual)
if [[ -n "$(git status --porcelain 2>/dev/null)" ]]; then
	echo ">> Atenção: há alterações não commitadas; elas também serão enviadas."
fi

EXCLUDES=(
	--exclude ".git/"
	--exclude ".gitignore"
	--exclude ".deploy.env"
	--exclude ".deploy.env.example"
	--exclude "deploy.sh"
	--exclude "README.md"
	--exclude "brand/"
	--exclude "tools/"
	--exclude "config.inc.php"
	--exclude ".claude/"
	--exclude ".vscode/"
	--exclude ".idea/"
	# Mantém no servidor o robots.txt gerado pelo painel (só é substituído se existir um local)
	--filter "P robots.txt"
)

if [[ "$REMOTE_COMPOSER" == "yes" ]]; then
	# Composer roda no servidor: não envia vendor/ nem apaga o vendor/ de lá
	EXCLUDES+=(--exclude "vendor/")
else
	if [[ ! -f vendor/autoload.php ]]; then
		echo "Erro: vendor/ não existe localmente. Rode 'composer install --no-dev' antes." >&2
		exit 1
	fi
fi

echo ">> Enviando arquivos para $DEPLOY_HOST:$DEPLOY_PATH"
# --delete remove no servidor arquivos que não existem mais aqui
# (os excluídos acima, como config.inc.php, são preservados)
rsync -avz --delete --chmod=Dg-w,Do-w,Fg-w,Fo-w $DRY_RUN -e "$SSH" "${EXCLUDES[@]}" ./ "$DEPLOY_HOST:$DEPLOY_PATH/"

if [[ -n "$DRY_RUN" ]]; then
	echo ">> Simulação concluída."
	exit 0
fi

# Restaura a permissão padrão do painel na pasta raiz do site
$SSH "$DEPLOY_HOST" "chmod 751 $DEPLOY_PATH"

if [[ "$REMOTE_COMPOSER" == "yes" ]]; then
	echo ">> Instalando dependências no servidor"
	$SSH "$DEPLOY_HOST" "cd $DEPLOY_PATH && composer install --no-dev --optimize-autoloader --no-interaction"
fi

if ! $SSH "$DEPLOY_HOST" "test -f $DEPLOY_PATH/config.inc.php"; then
	echo ">> Atenção: $DEPLOY_PATH/config.inc.php não existe no servidor."
	echo "   Crie-o a partir do config.example.inc.php, ex.:"
	echo "   $SSH $DEPLOY_HOST \"cp $DEPLOY_PATH/config.example.inc.php $DEPLOY_PATH/config.inc.php\""
fi

echo ">> Deploy concluído."
