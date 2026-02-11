#!/bin/bash
# =============================================================================
# Serenity Theme — Deploy Script
# Uploads agntix-child theme to mm.wedopixels.hu and flushes cache.
#
# Usage:
#   ./deploy.sh          — deploy all files
#   ./deploy.sh --dry    — show what would be uploaded without uploading
#   ./deploy.sh --quick  — skip verification step
# =============================================================================

set -e

REMOTE_USER="wedopixe1"
REMOTE_HOST="152.53.66.114"
REMOTE_BASE="/var/www/180b5e24-212c-47e2-b464-84cfc5107a3e/mm.wedopixels.hu"
REMOTE_THEME="$REMOTE_BASE/wp-content/themes/agntix-child"
LOCAL_THEME="$(cd "$(dirname "$0")" && pwd)/wp-theme-build/agntix-child"
REMOTE="$REMOTE_USER@$REMOTE_HOST"

DRY_RUN=false
QUICK=false

for arg in "$@"; do
    case $arg in
        --dry)  DRY_RUN=true ;;
        --quick) QUICK=true ;;
    esac
done

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

echo -e "${CYAN}=== Serenity Deploy ===${NC}"
echo "Local:  $LOCAL_THEME"
echo "Remote: $REMOTE:$REMOTE_THEME"
echo ""

# Collect files to upload (exclude . directories and OS junk)
FILES=()
while IFS= read -r -d '' file; do
    rel="${file#$LOCAL_THEME/}"
    FILES+=("$rel")
done < <(find "$LOCAL_THEME" -type f \
    ! -path '*/.git/*' \
    ! -path '*/.DS_Store' \
    ! -name 'Thumbs.db' \
    ! -name '*.map' \
    -print0 | sort -z)

echo -e "${YELLOW}Files to deploy (${#FILES[@]}):${NC}"
for f in "${FILES[@]}"; do
    echo "  $f"
done
echo ""

if $DRY_RUN; then
    echo -e "${YELLOW}Dry run — nothing uploaded.${NC}"
    exit 0
fi

# Ensure remote directories exist
DIRS=()
for f in "${FILES[@]}"; do
    dir=$(dirname "$f")
    if [ "$dir" != "." ]; then
        DIRS+=("$REMOTE_THEME/$dir")
    fi
done

# Deduplicate directories
UNIQUE_DIRS=($(printf '%s\n' "${DIRS[@]}" | sort -u))

if [ ${#UNIQUE_DIRS[@]} -gt 0 ]; then
    echo -e "${CYAN}Creating remote directories...${NC}"
    ssh "$REMOTE" "mkdir -p ${UNIQUE_DIRS[*]}"
fi

# Upload files
echo -e "${CYAN}Uploading files...${NC}"
for f in "${FILES[@]}"; do
    dir=$(dirname "$f")
    remote_dir="$REMOTE_THEME"
    if [ "$dir" != "." ]; then
        remote_dir="$REMOTE_THEME/$dir"
    fi
    scp -q "$LOCAL_THEME/$f" "$REMOTE:$remote_dir/" || {
        echo "  FAILED: $f"
        exit 1
    }
    echo -e "  ${GREEN}✓${NC} $f"
done

# Fix directory permissions (scp from Windows creates 700 dirs, web server needs 755)
echo ""
echo -e "${CYAN}Fixing permissions...${NC}"
ssh "$REMOTE" "find $REMOTE_THEME -type d -exec chmod 755 {} \; && find $REMOTE_THEME -type f -exec chmod 644 {} \;"
echo "  Directories: 755, Files: 644"

# Flush cache
echo ""
echo -e "${CYAN}Flushing cache...${NC}"
ssh "$REMOTE" "cd $REMOTE_BASE && php wp-cli.phar cache flush 2>/dev/null && echo 'Object cache flushed' || true"
ssh "$REMOTE" "cd $REMOTE_BASE && php wp-cli.phar eval 'do_action(\"litespeed_purge_all\");' 2>/dev/null && echo 'LiteSpeed cache purged' || true"

# Verify (unless --quick)
if ! $QUICK; then
    echo ""
    echo -e "${CYAN}Verifying...${NC}"
    REMOTE_COUNT=$(ssh "$REMOTE" "find $REMOTE_THEME -type f | wc -l")
    THEME_STATUS=$(ssh "$REMOTE" "cd $REMOTE_BASE && php wp-cli.phar theme status agntix-child 2>&1 | grep -E 'Status|Version'")
    PHP_CHECK=$(ssh "$REMOTE" "cd $REMOTE_BASE && php wp-cli.phar eval 'echo \"OK\";' 2>&1")

    echo "  Remote files: $REMOTE_COUNT"
    echo "  $THEME_STATUS"
    echo -n "  PHP health: "
    if [ "$PHP_CHECK" = "OK" ]; then
        echo -e "${GREEN}OK${NC}"
    else
        echo -e "${YELLOW}$PHP_CHECK${NC}"
    fi
fi

echo ""
echo -e "${GREEN}=== Deploy complete ===${NC}"
