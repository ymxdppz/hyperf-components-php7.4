#! /bin/bash
rm -rf runtime/container/
echo -e "已删除缓存文件"
if [ "$(docker inspect --format '{{.State.Running}}' "st-hyperf")" != "true" ]
then {
  echo -e "服务未启动,已删除缓存文件\n"
}
else {
  docker-compose down
  echo -e "已关闭服务"
}
fi
docker-compose up -d
sleep 1s
echo "服务已启动"